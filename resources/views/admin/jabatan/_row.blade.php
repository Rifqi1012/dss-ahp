<tr>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
        {{ $index }}
    </td>
    <td class="px-6 py-4">
        <div class="text-sm font-medium text-gray-900">{{ $jabatan->name }}</div>
        @if($jabatan->scope == 'all')
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800 mt-1">Pusat & Cabang</span>
        @elseif($jabatan->scope == 'pusat')
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800 mt-1">Khusus Pusat</span>
        @else
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800 mt-1">Khusus Cabang</span>
        @endif
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        @if($jabatan->level == 'atas')
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">KPI Atas</span>
        @else
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">KPI Bawah</span>
        @endif
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="text-sm text-gray-600 capitalize">
            {{ str_replace('_', ' ', $jabatan->role_system) }}
        </div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-center">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $jabatan->users_count > 0 ? 'bg-gray-100 text-gray-800' : 'bg-gray-50 text-gray-400' }}">
            {{ $jabatan->users_count }}
        </span>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        @if($jabatan->is_active)
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
        @else
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Nonaktif</span>
        @endif
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
        <a href="{{ route('admin.jabatan.edit', $jabatan->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
        
        @if($jabatan->is_active)
            <button type="button" @click="$dispatch('open-confirm-modal', { action: '{{ route('admin.jabatan.destroy', $jabatan->id) }}' })" class="text-red-600 hover:text-red-900">Nonaktifkan</button>
        @endif
    </td>
</tr>
