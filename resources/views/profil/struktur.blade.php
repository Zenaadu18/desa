@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in">
    <div class="mb-16 text-center">
        <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter">
            Struktur <span class="text-orange-500">Organisasi Pusat</span>
        </h2>
        <p class="text-gray-500 mt-2 font-medium italic text-sm">Berdasarkan Peraturan Gubernur NTT Nomor 96 Tahun 2023</p>
        <div class="w-20 h-1.5 bg-blue-900 mt-4 mx-auto rounded-full"></div>
    </div>

    <div class="flex flex-col items-center mb-0">
        <div class="w-80 p-5 bg-blue-900 text-white rounded-2xl shadow-xl text-center border-4 border-white relative z-20">
            <h4 class="text-[10px] text-orange-400 font-black uppercase tracking-widest mb-1">Kepala Badan</h4>
            <p class="font-bold text-sm">ALEXON LUMBA, SH, M.HUM</p>
            <p class="text-[8px] text-blue-200 mt-1 uppercase">NIP. 19670828 199510 1 001</p>
        </div>
        
        <div class="w-1 h-12 bg-gray-300"></div>
        
        <div class="hidden lg:block w-[85%] h-1 bg-gray-300 relative">
            <div class="absolute left-0 top-0 w-1 h-6 bg-gray-300"></div>
            <div class="absolute left-1/4 top-0 w-1 h-6 bg-gray-300"></div>
            <div class="absolute left-1/2 top-0 w-1 h-6 bg-gray-300"></div>
            <div class="absolute left-3/4 top-0 w-1 h-6 bg-gray-300"></div>
            <div class="absolute right-0 top-0 w-1 h-6 bg-gray-300"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 pt-6">
        
        <div class="flex flex-col items-center">
            <div class="w-full p-4 bg-gray-800 text-white rounded-xl shadow-md text-center min-h-[80px] flex flex-col justify-center border-b-4 border-gray-600">
                <h4 class="text-[8px] font-black uppercase tracking-widest text-gray-400">Sekretaris</h4>
                <p class="text-[9px] font-bold mt-1 uppercase">Drs. YOSEPH FLORIANUS NAPAL, MM</p>
            </div>
            <div class="w-0.5 h-6 bg-gray-200"></div> <div class="w-full space-y-3">
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-blue-900 uppercase">Kasubag Keuangan</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">BANNI BANGNGU GADA, SE</p>
                </div>
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-blue-900 uppercase">Kasubag Kepegawaian & Umum</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">APRIANUS A. RONDAK, S.STP</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center">
            <div class="w-full p-4 bg-orange-500 text-white rounded-xl shadow-md text-center min-h-[80px] flex flex-col justify-center border-b-4 border-orange-700">
                <h4 class="text-[8px] font-black uppercase tracking-widest opacity-80">Kabid Pendapatan I</h4>
                <p class="text-[9px] font-bold mt-1 uppercase">YOSEF M. RONALDUS AMAPIRAN, S.SI</p>
            </div>
            <div class="w-0.5 h-6 bg-gray-200"></div>
            <div class="w-full space-y-3">
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-orange-600 uppercase">Kasubid Pendataan & Penetapan</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">MARIA Y. D. HENDRAYANI, S.ST</p>
                </div>
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-orange-600 uppercase">Kasubid Pembukuan & Penagihan</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">FRANCE F. G. NAIBOBE, S.STP, MM</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center">
            <div class="w-full p-4 bg-orange-500 text-white rounded-xl shadow-md text-center min-h-[80px] flex flex-col justify-center border-b-4 border-orange-700">
                <h4 class="text-[8px] font-black uppercase tracking-widest opacity-80">Kabid Pendapatan II</h4>
                <p class="text-[9px] font-bold mt-1 uppercase">HERONIMUS HAYANTOWATI, S.FIL, MM</p>
            </div>
            <div class="w-0.5 h-6 bg-gray-200"></div>
            <div class="w-full space-y-3">
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-orange-600 uppercase">Kasubid Pendataan & Penerimaan I</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">KAREL EBEN UMBU KABALLU, S.STP</p>
                </div>
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-orange-600 uppercase">Kasubid Pendataan & Penerimaan II</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">ROLINDA INNEKE FOENAY, S.KOM</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center">
            <div class="w-full p-4 bg-blue-900 text-white rounded-xl shadow-md text-center min-h-[80px] flex flex-col justify-center border-b-4 border-blue-950">
                <h4 class="text-[8px] font-black uppercase tracking-widest opacity-80 leading-tight">Kabid Analisa &<br>Penatausahaan Aset</h4>
                <p class="text-[9px] font-bold mt-1 uppercase">DENNY SAMUEL SANDY, SH</p>
            </div>
            <div class="w-0.5 h-6 bg-gray-200"></div>
            <div class="w-full space-y-3">
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-blue-900 uppercase">Kasubid Analisa & Pengadaan</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">FIRMINUS KAPITAN, S.STP</p>
                </div>
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-blue-900 uppercase">Kasubid Penatausahaan Aset</h5>
                    <p class="text-[9px] text-gray-400 italic">Posisi Staf/Pelaksana</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-center">
            <div class="w-full p-4 bg-blue-900 text-white rounded-xl shadow-md text-center min-h-[80px] flex flex-col justify-center border-b-4 border-blue-950">
                <h4 class="text-[8px] font-black uppercase tracking-widest opacity-80 leading-tight">Kabid Pemanfaatan &<br>Pengamanan Aset</h4>
                <p class="text-[9px] font-bold mt-1 uppercase">DRS. DOMINIKUS D. PAYONG, MA</p>
            </div>
            <div class="w-0.5 h-6 bg-gray-200"></div>
            <div class="w-full space-y-3">
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-blue-900 uppercase">Kasubid Pemindahtanganan</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">YUS RESSIE, SH</p>
                </div>
                <div class="p-3 bg-white border border-gray-200 rounded-lg shadow-sm text-center">
                    <h5 class="text-[8px] font-black text-blue-900 uppercase">Kasubid Pengamanan & Sengketa</h5>
                    <p class="text-[9px] text-gray-700 font-bold leading-tight">PAULUS NESI, S.ST</p>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-20 flex flex-col items-center">
        <div class="w-1 h-10 bg-gray-200"></div>
        <div class="px-10 py-3 bg-gray-100 border border-gray-300 rounded-full">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.5em]">Unit Pelaksana Teknis Daerah (UPTD)</p>
        </div>
    </div>
</div>
@endsection