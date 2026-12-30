@if ($url)
    <div class="flex justify-center">
        <img src="{{ $url }}" alt="Preview" class="max-h-[70vh] rounded object-contain" />
    </div>
@else
    <p class="text-center text-gray-500">Tidak ada gambar.</p>
@endif
