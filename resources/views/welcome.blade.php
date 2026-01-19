<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>diStreaming - Platform Film</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans antialiased">

    <nav class="bg-gray-800 border-b border-gray-700 fixed w-full z-10 top-0 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-2">
                    <span class="text-3xl">🍿</span>
                    <span class="text-red-600 text-2xl font-bold tracking-wider">diStreaming</span>
                </div>
                <div>
                    <input type="text" placeholder="Cari film..." class="bg-gray-700 text-white px-4 py-1 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-red-500 border border-gray-600">
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-24 mb-10">
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-2xl font-semibold border-l-4 border-red-600 pl-4">Sedang Tayang</h2>
            <span class="text-sm text-gray-400">Urut berdasarkan Rating Tertinggi</span>
        </div>

        <div id="movieContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <p class="text-gray-500 col-span-full text-center animate-pulse">Sedang memuat data film...</p>
        </div>
    </main>

    <script>
        // Panggil API Laravel kita
        fetch('/api/movies?sort_by=rating&order=desc')
            .then(response => response.json())
            .then(result => {
                const container = document.getElementById('movieContainer');
                container.innerHTML = ''; // Hapus text loading

                // Looping data film
                result.data.forEach(movie => {
                    // Logika Warna Badge Rating
                    let badgeColor = 'bg-gray-600';
                    if(movie.rating_class === 'Top Rated') badgeColor = 'bg-yellow-500 text-black';
                    else if(movie.rating_class === 'Popular') badgeColor = 'bg-green-600';
                    else badgeColor = 'bg-blue-600';

                    // Buat Kartu Film (HTML Card)
                    const card = `
                        <div class="bg-gray-800 rounded-xl overflow-hidden shadow-lg hover:scale-105 transition-transform duration-300 group cursor-pointer border border-gray-700">
                            <div class="relative h-48 bg-gray-700 flex items-center justify-center overflow-hidden">
                                <span class="text-6xl group-hover:scale-110 transition duration-500">🎬</span>
                                <div class="absolute top-2 right-2 px-2 py-1 text-xs font-bold rounded ${badgeColor}">
                                    ${movie.rating}
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="text-lg font-bold truncate text-white">${movie.title}</h3>
                                <div class="flex justify-between text-xs text-gray-400 mt-1">
                                    <span>${movie.category.name}</span>
                                    <span>${movie.release_year}</span>
                                </div>
                                <p class="text-gray-400 text-sm mt-2 line-clamp-2 leading-relaxed">${movie.description}</p>
                                <div class="mt-4 pt-3 border-t border-gray-700 flex justify-between items-center">
                                    <span class="text-xs font-mono text-yellow-400 tracking-wide">${movie.rating_class}</span>
                                    <button class="text-xs text-white bg-red-600 hover:bg-red-700 px-3 py-1 rounded transition">Detail</button>
                                </div>
                            </div>
                        </div>
                    `;
                    container.innerHTML += card;
                });
            })
            .catch(err => console.error("Gagal ambil data:", err));
    </script>
</body>
</html>