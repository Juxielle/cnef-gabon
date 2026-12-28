"""Local French-to-English inference. Run with --install once per deployment."""
import hashlib
import json
import re
import subprocess
import sys
import urllib.request
import zipfile
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1] / "storage/app/private/translation"
MODEL = ROOT / "translate-fr_en-1_9"
PACKAGES = ROOT / "packages"
DIGEST = "3b3052fee6bb1e8e8e632a26a723eb2a2c7710dfe73ba61ffd9b83e85d4f14c1"


def install():
    ROOT.mkdir(parents=True, exist_ok=True)
    subprocess.run([
        sys.executable, "-m", "pip", "install", "--only-binary=:all:",
        "--target", str(PACKAGES), "ctranslate2==4.9.5", "sentencepiece==0.2.3"
    ], check=True)
    archive = ROOT / "fr-en.zip"
    if not archive.exists():
        urllib.request.urlretrieve("https://argos-net.com/v1/translate-fr_en-1_9.argosmodel", archive)
    if hashlib.sha256(archive.read_bytes()).hexdigest() != DIGEST:
        raise ValueError("Unexpected Argos model checksum")
    with zipfile.ZipFile(archive) as package:
        package.extractall(ROOT, members=[
            entry for entry in package.namelist()
            if entry.startswith(MODEL.name + "/model/")
            or entry in (MODEL.name + "/sentencepiece.model", MODEL.name + "/README.md")
        ])


def translate(texts):
    sys.path.insert(0, str(PACKAGES))
    import ctranslate2
    import sentencepiece

    tokenizer = sentencepiece.SentencePieceProcessor(model_file=str(MODEL / "sentencepiece.model"))
    engine = ctranslate2.Translator(str(MODEL / "model"), device="cpu", intra_threads=2)
    batches = []
    owners = []
    for i, text in enumerate(texts):
        # Split long paragraphs before inference to avoid the model's input limit.
        for sentence in re.split(r"(?<=[.!?])\s+(?=[A-ZÀ-Þ])", text):
            tokens = tokenizer.encode(sentence, out_type=str)
            while tokens:
                end = min(240, len(tokens))
                if len(tokens) > end:
                    while end > 180 and not tokens[end].startswith("▁"):
                        end -= 1
                batches.append(tokens[:end])
                owners.append(i)
                tokens = tokens[end:]

    output = [[] for _ in texts]
    results = engine.translate_batch(batches, beam_size=2, max_batch_size=16, max_decoding_length=480)
    for i, result in zip(owners, results):
        output[i].append("".join(result.hypotheses[0]).replace("▁", " ").strip())
    return [" ".join(parts) for parts in output]


if __name__ == "__main__":
    if sys.argv[1:] == ["--install"]:
        install()
    else:
        print(json.dumps(translate(json.load(sys.stdin.buffer))))
