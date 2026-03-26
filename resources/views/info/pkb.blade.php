@extends('layouts.app')

@section('content')
<div class="bg-gray-100 min-h-screen py-8 md:py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8 text-center md:text-left">
            <h1 class="text-3xl md:text-4xl font-black text-black leading-tight">Info Pajak Kendaraan Bermotor</h1>
            <p class="text-gray-700 mt-2 font-medium text-sm md:text-base">Cek status pajak kendaraan Anda secara online</p>
        </div>

        <div class="bg-white rounded-[2rem] shadow-xl border-2 border-gray-200 p-6 md:p-12">
            <form action="{{ route('pkb.cek') }}" method="POST">
                @csrf
                
                <div class="mb-8">
                    <label class="block text-xs md:text-sm font-black text-black uppercase tracking-wider mb-3">Nomor Polisi</label>
                    <div class="flex gap-2 items-center">
                        <input type="text" id="nopol_depan" maxlength="2" placeholder="DH"
                            class="w-1/4 md:w-24 bg-gray-50 border-2 border-gray-300 rounded-2xl px-2 py-4 text-center text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all uppercase placeholder:text-gray-300">

                        <input type="text" id="nopol_tengah" maxlength="4" placeholder="1234" pattern="\d*" inputmode="numeric"
                            class="w-2/4 md:flex-1 bg-gray-50 border-2 border-gray-300 rounded-2xl px-2 py-4 text-center text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all placeholder:text-gray-300">

                        <input type="text" id="nopol_belakang" maxlength="3" placeholder="AA"
                            class="w-1/4 md:w-28 bg-gray-50 border-2 border-gray-300 rounded-2xl px-2 py-4 text-center text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all uppercase placeholder:text-gray-300">

                        <input type="hidden" name="nopol" id="nopol_final">
                    </div>
                </div>

                <div class="mb-10">
                    <label class="block text-xs md:text-sm font-black text-black uppercase tracking-wider mb-3">No Rangka (5 Digit Terakhir)</label>
                    <input type="text" name="rangka" required maxlength="5" placeholder="12345" inputmode="numeric"
                        class="w-full bg-gray-50 border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all placeholder:text-gray-400">
                </div>

                <div class="flex justify-start">
                    <button type="submit"
                        class="w-full md:w-auto bg-blue-700 hover:bg-blue-800 text-white px-12 py-5 rounded-2xl font-black text-lg flex items-center justify-center gap-3 shadow-lg shadow-blue-200 transition-all active:scale-95">
                        <i class="fas fa-search"></i> 
                        <span>Cari Data Kendaraan</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-8 px-2">
            <div class="flex items-start gap-3 text-black font-semibold text-xs md:text-sm bg-blue-50 p-4 rounded-2xl border border-blue-100">
                <i class="fas fa-info-circle mt-0.5 text-blue-700"></i>
                <p>Data yang ditampilkan adalah data real-time dari database Samsat NTT. Pastikan data input sudah benar.</p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = [
            document.getElementById('nopol_depan'),
            document.getElementById('nopol_tengah'),
            document.getElementById('nopol_belakang')
        ];
        const final = document.getElementById('nopol_final');

        function updateNopol() {
            final.value = inputs.map(i => i.value).join('').replace(/\s/g, '').toUpperCase();
        }

        inputs.forEach((input, index) => {
            input.addEventListener('input', function() {
                updateNopol();
                // Auto focus ke box selanjutnya
                if (this.value.length === this.maxLength && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            // Handle backspace untuk kembali ke box sebelumnya
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });
    });
</script>
@endsection