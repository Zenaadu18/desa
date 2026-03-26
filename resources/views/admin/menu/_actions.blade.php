<div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
    <a href="{{ route('admin.menu.edit', $item->id) }}" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-100 rounded-lg transition-all">
        <i class="fas fa-edit text-xs"></i>
    </a>
    
    <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini beserta anak-anaknya?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-100 rounded-lg transition-all">
            <i class="fas fa-trash text-xs"></i>
        </button>
    </form>
</div>