@extends('admin.layouts.app')

@section('title', 'Tableau de bord')
@section('subtitle', 'CNEF Gabon · '.now()->locale(app()->getLocale())->translatedFormat('l j F Y'))

@section('content')
@php
  $icons = [
    'admin.acteurs.index' => 'M3 21h18M5 18V9m5 9V9m4 9V9m5 9V9M2 6l10-4 10 4v1H2z',
    'admin.textes.index' => 'M5 3h10l4 4v14H5z M14 3v5h5M9 12h6m-6 4h6',
    'admin.etudes.index' => 'M12 6Q7 3 2 5v14q5-2 10 1 5-3 10-1V5q-5-2-10 1v14',
    'admin.secteurs.index' => 'M3 3v18h18M8 16v-5m5 5V5m5 11V8',
    'admin.actualites.index' => 'M6 4h15v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8h3v10M10 8h7m-7 4h7m-7 4h4',
    'admin.veille-innovations.index' => 'M9 17c0-3-4-3-4-8a7 7 0 1 1 14 0c0 5-4 5-4 8zM10 21h4',
    'admin.annonces.index' => 'M3 9h5l12-5v15L8 14H3zM8 9v5l2 6H6l-2-6',
    'admin.liens.index' => 'M10 13a5 5 0 0 1 0-7l2-2a5 5 0 0 1 7 7l-2 2M14 11a5 5 0 0 1 0 7l-2 2a5 5 0 0 1-7-7l2-2',
  ];
@endphp

<div class="dashboard">
  <section class="dash-follow">
    <svg class="dash-waves" viewBox="0 0 400 200" aria-hidden="true">
      @for ($i = 0; $i < 22; $i++)
        <path d="M0 200 Q180 {{ 140 - $i * 8 }} 250 100 T420 {{ 10 + $i * 6 }}"/>
      @endfor
    </svg>
    <h2>Suivi des demandes</h2>
    <div class="dash-metrics">
      @foreach ($pending as $item)
        <a href="{{ route($item['route']) }}">
          <strong>{{ $item['value'] }}</strong>
          {{ $item['label'] }}
        </a>
      @endforeach
    </div>
  </section>

  <section class="dash-actions">
    <h2>Accès rapide</h2>
    @foreach (['actualites' => 'Publier une actualité', 'acteurs' => 'Ajouter un acteur', 'textes' => 'Ajouter un texte'] as $resource => $label)
      <a href="{{ route('admin.'.$resource.'.create') }}"><span aria-hidden="true">+</span>{{ $label }}</a>
    @endforeach
    <a href="{{ route('admin.messages.index') }}">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 5h20v14H2zM2 6l10 7L22 6"/></svg>
      Messages reçus
    </a>
  </section>

  <section class="dash-content">
    <h2>Contenu du site</h2>
    <div class="dash-list">
      @foreach ($stats as $item)
        <a href="{{ route($item['route']) }}">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icons[$item['route']] }}"/></svg>
          {{ $item['label'] }}
          <strong>{{ $item['value'] }}</strong>
        </a>
      @endforeach
    </div>
  </section>

  <section class="dash-news">
    <h2>Dernières actualités ajoutées</h2>
    @forelse ($recent as $article)
      <a href="{{ route('admin.actualites.edit', $article) }}">
        <small>{{ $article->date_publication }}</small>
        <span>{{ $article->titre }}</span>
      </a>
    @empty
      <p>Aucune actualité pour le moment.</p>
    @endforelse
    <a class="dash-all" href="{{ route('admin.actualites.index') }}">Toutes les actualités →</a>
  </section>
</div>
@endsection
