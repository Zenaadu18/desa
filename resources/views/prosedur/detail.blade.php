@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4 md:px-20">
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">
            <div class="p-8 md:p-12 border-b border-gray-50">
                <h1 class="text-4xl md:text-5xl font-black text-blue-900 leading-tight mb-6">
                    {{ $prosedur['title'] }}
                </h1>
                
                <div class="bg-gray-100 rounded-2xl p-4 mb-10 flex justify-center">
                    <img src="{{ asset('img/prosedur/' . $prosedur['image']) }}" alt="Diagram Alur" class="max-w-full h-auto shadow-md rounded-lg">
                </div>

                <div class="prose prose-blue max-w-none">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 uppercase tracking-wider border-l-4 border-blue-600 pl-4">Deskripsi Pelayanan</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        {{ $prosedur['desc'] }}
                    </p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-0">
                <div class="p-8 md:p-12 bg-gray-50/50">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-clipboard-list text-blue-600 mr-3"></i> Persyaratan
                    </h3>
                    <ul class="space-y-4">
                        @foreach($prosedur['syarat'] as $item)
                        <li class="flex items-start text-gray-600">
                            <span class="h-6 w-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold mr-3 mt-0.5 shrink-0">{{ $loop->iteration }}</span>
                            <span class="text-md font-medium">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="p-8 md:p-12 bg-white">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-info-circle text-orange-500 mr-3"></i> Keterangan
                    </h3>
                    @if(isset($prosedur['note']))
                    <div class="bg-orange-50 border-l-4 border-orange-400 p-6 rounded-r-xl">
                        <p class="text-orange-800 font-medium italic">
                            {{ $prosedur['note'] }}
                        </p>
                    </div>
                    @else
                    <p class="text-gray-400 italic">Tidak ada keterangan tambahan khusus.</p>
                    @endif
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection