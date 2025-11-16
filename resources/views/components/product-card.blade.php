<div class="card h-100 shadow-sm">
                {{-- Gambar produk --}}
                @if (!empty($image))
                    <img src="{{ asset($image) }}" 
                        class="card-img-top" 
                        alt="{{ $name }}">
                @else
                    <img src="https://via.placeholder.com/300x200.png?text=No+Image" 
                        class="card-img-top" 
                        alt="Default Product Image">
                @endif

                {{-- Konten produk --}}
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">{{ $category ?? 'Uncategorized' }}</span>
                    <h5 class="card-title">{{ $name }}</h5>
                    <p class="card-text">{{ $description }}</p>
                    <p class="card-text">
                        <strong>Price:</strong> ${{ number_format($price, 2) }}
                    </p>
                </div>

                {{-- Tombol aksi --}}
                <div class="card-footer bg-transparent border-top-0">
                    <a href="{{ route('product.detail', $id) }}" class="btn btn-primary w-100">View Details</a>
                </div>
</div>