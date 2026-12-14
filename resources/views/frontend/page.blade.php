@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Informasi Desa"
        :title="$page->title"
        :subtitle="'Terakhir diperbarui: ' . $page->updated_at->translatedFormat('d M Y')"
        :breadcrumbs="[['label' => $page->title]]"
    />

    <div class="civic-container max-w-4xl -mt-10 relative z-20">
        <article class="civic-card p-6 sm:p-10">
            <div class="prose prose-slate max-w-none prose-img:rounded-xl prose-headings:text-slate-900 prose-a:text-blue-700">
                {!! clean($page->content) !!}
            </div>
        </article>
    </div>
</div>
@endsection
