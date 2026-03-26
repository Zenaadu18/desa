@extends('layouts.admin')

@section('content')
<div id="editor-root" class="h-screen flex flex-col -m-8 bg-[#fdfdfd] overflow-hidden font-['Plus_Jakarta_Sans'] text-slate-700 transition-all duration-500">
    
    {{-- 1. MODAL: TEMPLATE PICKER (Muncul saat pertama kali) --}}
    <div id="template-modal" class="fixed inset-0 z-[1000] flex items-center justify-center bg-slate-900/40 backdrop-blur-md animate-in fade-in duration-300">
        <div class="bg-white w-full max-w-4xl rounded-[2rem] shadow-2xl overflow-hidden">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <div>
                    <h3 class="text-xl font-extrabold text-slate-900">Mulai Desain Halaman</h3>
                    <p class="text-sm text-slate-500">Pilih struktur awal atau mulai dari kanvas kosong.</p>
                </div>
                <button onclick="closeTemplates()" class="w-10 h-10 rounded-full hover:bg-slate-200 flex items-center justify-center transition-all"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-8 grid grid-cols-3 gap-6">
                <div onclick="applyTemplate('empty')" class="template-item group border-dashed border-2">
                    <div class="h-24 bg-slate-50 rounded-xl mb-3 flex items-center justify-center"><i class="fa-solid fa-plus text-slate-300 text-2xl group-hover:scale-110 transition-transform"></i></div>
                    <span class="font-bold text-sm">Kanvas Kosong</span>
                </div>
                <div onclick="applyTemplate('profil')" class="template-item group">
                    <div class="h-24 bg-indigo-50 rounded-xl mb-3 flex items-center justify-center"><i class="fa-solid fa-landmark text-indigo-400 text-2xl"></i></div>
                    <span class="font-bold text-sm">Profil Instansi</span>
                </div>
                <div onclick="applyTemplate('layanan')" class="template-item group">
                    <div class="h-24 bg-emerald-50 rounded-xl mb-3 flex items-center justify-center"><i class="fa-solid fa-hand-holding-dollar text-emerald-400 text-2xl"></i></div>
                    <span class="font-bold text-sm">Layanan Pajak</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. TOPBAR --}}
    <header id="main-topbar" class="h-14 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0 z-[100] transition-transform duration-500 shadow-sm">
        <div class="flex items-center space-x-4">
            <button onclick="toggleSidebar('left')" class="p-2 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-indigo-600 transition-all cursor-pointer">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
            <div class="h-6 w-px bg-slate-200"></div>
            <h2 class="text-sm font-bold text-slate-800 tracking-tight">{{ $selectedMenu->name }} <span class="text-slate-300 font-normal mx-2">/</span> <span class="text-indigo-600 uppercase text-[10px] tracking-widest">Editor Mode</span></h2>
        </div>

        <div class="flex items-center space-x-3">
            <button onclick="enterPreviewMode()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-[11px] font-bold transition-all cursor-pointer">
                <i class="fa-solid fa-eye mr-1.5"></i> PREVIEW
            </button>
            <button onclick="savePage()" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-[11px] font-black uppercase tracking-widest shadow-lg shadow-indigo-100 transition-all cursor-pointer">
                Simpan & Publish
            </button>
            <button onclick="toggleSidebar('right')" class="p-2 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-indigo-600 transition-all cursor-pointer">
                <i class="fa-solid fa-sliders"></i>
            </button>
        </div>
    </header>

    <div class="flex-1 flex overflow-hidden relative">
        {{-- EXIT PREVIEW BUTTON --}}
        <button id="exit-preview" onclick="exitPreviewMode()" class="hidden fixed top-6 right-6 z-[2000] bg-rose-600 text-white px-6 py-3 rounded-full font-black text-[10px] tracking-widest shadow-2xl hover:scale-105 transition-all cursor-pointer">
            <i class="fa-solid fa-xmark mr-2"></i> EXIT PREVIEW
        </button>

        {{-- LEFT SIDEBAR: WIDGETS --}}
        <aside id="sidebar-left" class="w-72 bg-white border-r border-slate-200 flex flex-col shrink-0 transition-all duration-500 ease-in-out z-50">
            <div class="p-5 overflow-y-auto custom-scrollbar h-full">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 border-b pb-2">Basic Elements</p>
                <div class="grid grid-cols-2 gap-2 mb-6">
                    <div onclick="injectHTML('text')" class="widget-btn group cursor-pointer">
                        <i class="fa-solid fa-font text-slate-400 group-hover:text-indigo-500"></i>
                        <span>Tambah Teks</span>
                    </div>
                    <div onclick="document.getElementById('img-upload').click()" class="widget-btn group cursor-pointer">
                        <i class="fa-solid fa-image text-slate-400 group-hover:text-purple-500"></i>
                        <span>Gambar</span>
                    </div>
                </div>

                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 border-b pb-2">Layout Blocks</p>
                <div class="space-y-2">
                    <div onclick="injectHTML('hero')" class="widget-row group cursor-pointer">
                        <i class="fa-solid fa-window-maximize text-blue-500"></i>
                        <div class="text-left"><b class="block text-[11px]">Hero Section</b><span class="text-[9px] text-slate-400">Header visual utama</span></div>
                    </div>
                    <div onclick="injectHTML('stats')" class="widget-row group cursor-pointer">
                        <i class="fa-solid fa-chart-simple text-emerald-500"></i>
                        <div class="text-left"><b class="block text-[11px]">Stats Grid</b><span class="text-[9px] text-slate-400">Data & Angka Realisasi</span></div>
                    </div>
                    <div onclick="injectHTML('table')" class="widget-row group cursor-pointer">
                        <i class="fa-solid fa-table-list text-amber-500"></i>
                        <div class="text-left"><b class="block text-[11px]">Data Table</b><span class="text-[9px] text-slate-400">List Aset / Pajak</span></div>
                    </div>
                </div>
                
                <input type="file" id="img-upload" class="hidden" accept="image/*" onchange="handleImageUpload(this)">
            </div>
        </aside>

        {{-- MAIN AREA: CANVAS --}}
        <main id="main-canvas" class="flex-1 overflow-y-auto bg-[#f1f5f9] p-6 md:p-10 flex flex-col items-center custom-scrollbar transition-all duration-500">
            
            {{-- Floating Toolbar --}}
            <div id="floating-toolbar" class="hidden fixed z-[900] bg-white/90 backdrop-blur border border-slate-200 shadow-xl rounded-xl p-1.5 flex items-center space-x-1 animate-in zoom-in duration-200">
                <button onclick="moveElement('up')" class="tool-btn hover:text-indigo-600 cursor-pointer"><i class="fa-solid fa-arrow-up"></i></button>
                <button onclick="moveElement('down')" class="tool-btn hover:text-indigo-600 cursor-pointer"><i class="fa-solid fa-arrow-down"></i></button>
                <div class="w-px h-4 bg-slate-200 mx-1"></div>
                <button onclick="duplicateElement()" class="tool-btn hover:text-emerald-600 cursor-pointer"><i class="fa-solid fa-copy"></i></button>
                <button onclick="deleteElement()" class="tool-btn hover:text-rose-600 cursor-pointer"><i class="fa-solid fa-trash-can"></i></button>
                <button onclick="showAllPanels()" class="tool-btn text-indigo-600 bg-indigo-50 ml-1 cursor-pointer" title="Buka Menu"><i class="fa-solid fa-expand"></i></button>
            </div>

            {{-- THE CANVAS (WIDE) --}}
            <div id="preview-frame" class="w-full max-w-[1600px] bg-white shadow-2xl transition-all duration-700 min-h-full flex flex-col border border-slate-200 rounded-lg overflow-hidden relative">
                <div id="visual-editor" contenteditable="true" class="p-8 md:p-12 outline-none min-h-[900px] transition-all duration-500">
                    </div>
            </div>
            
            <div class="h-24 w-full shrink-0"></div>
        </main>

        {{-- RIGHT SIDEBAR: INSPECTOR --}}
        <aside id="sidebar-right" class="w-72 bg-white border-l border-slate-200 flex flex-col shrink-0 transition-all duration-500 ease-in-out z-50">
            <div class="p-6">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 border-b pb-2 text-center">Styling</p>
                <div class="space-y-6">
                    <div>
                        <label class="inspector-label">Lebar Konten (%)</label>
                        <input type="range" min="10" max="100" value="100" oninput="applyStyle('width', this.value+'%')" class="pro-range accent-indigo-600 cursor-pointer">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="inspector-label">Warna Teks</label>
                            <input type="color" oninput="applyStyle('color', this.value)" class="color-swatch cursor-pointer">
                        </div>
                        <div>
                            <label class="inspector-label">Background</label>
                            <input type="color" oninput="applyStyle('backgroundColor', this.value)" class="color-swatch cursor-pointer">
                        </div>
                    </div>
                    <div>
                        <label class="inspector-label">Jarak Atas/Bawah (px)</label>
                        <input type="range" min="0" max="100" value="15" oninput="applyStyle('paddingBlock', this.value+'px')" class="pro-range accent-emerald-500 cursor-pointer">
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

{{-- Database Sync Form --}}
<form id="save-form" action="{{ route('admin.pages.store') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="menu_id" value="{{ $selectedMenu->id }}">
    <textarea name="content" id="save-content"></textarea>
</form>

<style>
    /* Spacing & Components */
    .widget-btn { @apply p-3 bg-white border border-slate-100 rounded-xl flex flex-col items-center transition-all hover:border-indigo-500 hover:shadow-md; }
    .widget-btn span { @apply text-[9px] font-bold text-slate-500 uppercase mt-2; }
    .widget-row { @apply p-3 bg-white border border-slate-50 rounded-xl flex items-center space-x-3 transition-all hover:border-indigo-500 hover:bg-indigo-50/30; }
    .tool-btn { @apply w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 transition-all text-xs; }
    .inspector-label { @apply text-[9px] font-black text-slate-500 uppercase block mb-2; }
    .pro-range { @apply w-full h-1 bg-slate-100 rounded-lg appearance-none; }
    .color-swatch { @apply w-full h-10 border-none p-1 rounded-lg bg-slate-50; }
    
    /* Layout State */
    .sidebar-collapsed { @apply w-0 opacity-0 border-none overflow-hidden; }
    .preview-active #main-topbar { transform: translateY(-100%); position: absolute; }
    .preview-active #main-canvas { padding: 0 !important; background: white !important; }
    .preview-active #preview-frame { max-width: 100% !important; border: none !important; border-radius: 0 !important; shadow: none !important; }
    .preview-active .builder-el { cursor: default; }
    .preview-active .builder-el:hover { outline: none !important; }

    /* Builder Core */
    .builder-el { position: relative !important; transition: all 0.2s; margin-bottom: 0.5rem; } /* Jarak antar widget dirapatkan */
    .builder-el:hover { outline: 2px solid #6366f1; outline-offset: 4px; border-radius: 2px; }
    
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<script>
    let activeElement = null;

    // Sidebar Toggles
    function toggleSidebar(side) { document.getElementById(`sidebar-${side}`).classList.toggle('sidebar-collapsed'); }
    function hideAllPanels() { 
        document.getElementById('sidebar-left').classList.add('sidebar-collapsed'); 
        document.getElementById('sidebar-right').classList.add('sidebar-collapsed'); 
    }
    function showAllPanels() { 
        document.getElementById('sidebar-left').classList.remove('sidebar-collapsed'); 
        document.getElementById('sidebar-right').classList.remove('sidebar-collapsed'); 
    }

    // Modal Template
    function closeTemplates() { document.getElementById('template-modal').classList.add('hidden'); }
    function applyTemplate(type) {
        const editor = document.getElementById('visual-editor');
        if(type === 'empty') {
            editor.innerHTML = '';
        } else if(type === 'profil') {
            editor.innerHTML = `
                <div class="builder-el" style="padding:60px; background:#1e3a8a; color:white; border-radius:15px; text-align:center;">
                    <h1 style="font-size:42px; font-weight:900; color:white;">BAPENDA PROVINSI NTT</h1>
                    <p style="opacity:0.8;">Melayani dengan Transparansi dan Akuntabilitas.</p>
                </div>
                <div class="builder-el" style="padding:30px; display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                    <div style="padding:20px; border:1px solid #eee; border-radius:10px;"><h3>Visi</h3><p>Meningkatkan PAD secara berkelanjutan.</p></div>
                    <div style="padding:20px; border:1px solid #eee; border-radius:10px;"><h3>Misi</h3><p>Optimalisasi sistem perpajakan digital.</p></div>
                </div>`;
        }
        closeTemplates();
        initListeners();
    }

    // Widget Injection
    function injectHTML(type) {
        let html = '';
        switch(type) {
            case 'text':
                html = `<div class="builder-el" style="padding:15px; font-size:16px;">Tulis teks Anda di sini...</div>`;
                break;
            case 'hero':
                html = `<div class="builder-el" style="padding:80px 40px; background:linear-gradient(to right, #4f46e5, #3b82f6); color:white; border-radius:20px; text-align:center;">
                            <h1 style="font-size:40px; font-weight:900; color:white;">Headline Utama</h1>
                        </div>`;
                break;
            case 'stats':
                html = `<div class="builder-el" style="padding:20px; display:grid; grid-template-columns:repeat(3, 1fr); gap:15px; background:#f8fafc; border-radius:15px;">
                            <div style="text-align:center;"><small>REALISASI</small><h3 style="margin:0; color:#4f46e5;">95%</h3></div>
                            <div style="text-align:center;"><small>TARGET</small><h3 style="margin:0; color:#10b981;">10 M</h3></div>
                            <div style="text-align:center;"><small>SISA</small><h3 style="margin:0; color:#f59e0b;">500 JT</h3></div>
                        </div>`;
                break;
        }
        document.getElementById('visual-editor').insertAdjacentHTML('beforeend', html);
        initListeners();
    }

    function handleImageUpload(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = `<div class="builder-el" style="text-align:center;"><img src="${e.target.result}" style="max-width:100%; border-radius:15px;"></div>`;
                document.getElementById('visual-editor').insertAdjacentHTML('beforeend', img);
                initListeners();
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Builder Engine
    function initListeners() {
        const editor = document.getElementById('visual-editor');
        const toolbar = document.getElementById('floating-toolbar');

        editor.querySelectorAll('.builder-el').forEach(el => {
            el.onclick = function(e) {
                if(document.getElementById('editor-root').classList.contains('preview-active')) return;
                e.stopPropagation();
                activeElement = this;
                
                hideAllPanels(); // Auto hide menu saat edit
                
                const rect = this.getBoundingClientRect();
                toolbar.style.display = 'flex';
                toolbar.style.top = `${rect.top - 50}px`;
                toolbar.style.left = `${rect.left + (rect.width/2) - (toolbar.offsetWidth/2)}px`;
            };
        });
    }

    function enterPreviewMode() {
        document.getElementById('editor-root').classList.add('preview-active');
        document.getElementById('exit-preview').classList.remove('hidden');
        document.getElementById('visual-editor').setAttribute('contenteditable', 'false');
        document.getElementById('floating-toolbar').style.display = 'none';
        hideAllPanels();
    }

    function exitPreviewMode() {
        document.getElementById('editor-root').classList.remove('preview-active');
        document.getElementById('exit-preview').classList.add('hidden');
        document.getElementById('visual-editor').setAttribute('contenteditable', 'true');
        showAllPanels();
    }

    function moveElement(dir) {
        if(!activeElement) return;
        if(dir === 'up' && activeElement.previousElementSibling) activeElement.parentNode.insertBefore(activeElement, activeElement.previousElementSibling);
        if(dir === 'down' && activeElement.nextElementSibling) activeElement.parentNode.insertBefore(activeElement.nextElementSibling, activeElement);
        setTimeout(initListeners, 50);
    }

    function deleteElement() { if(activeElement) { activeElement.remove(); document.getElementById('floating-toolbar').style.display = 'none'; } }
    function duplicateElement() { if(activeElement) { const clone = activeElement.cloneNode(true); activeElement.after(clone); initListeners(); } }
    function applyStyle(prop, val) { if(activeElement) activeElement.style[prop] = val; }

    function savePage() {
        const editor = document.getElementById('visual-editor');
        document.getElementById('save-content').value = editor.innerHTML;
        document.getElementById('save-form').submit();
    }

    initListeners();
</script>
@endsection