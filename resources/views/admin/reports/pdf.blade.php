
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Cikal Barokah Digital Printing</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #F5C400;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            color: #171717;
        }

        .header p {
            margin: 5px 0;
            font-size: 10px;
        }

        .section-title {
            background: #171717;
            color: #ffffff;
            padding: 8px;
            font-size: 12px;
            margin-top: 18px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th {
            background: #F5C400;
            color: #171717;
            padding: 8px;
            border: 1px solid #ccc;
            text-align: left;
        }

        td {
            padding: 7px;
            border: 1px solid #ccc;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .report-image {
            width: 75px;
            height: 55px;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 12px;
        }
    </style>
</head>

<body>

    @php
        // Fungsi membaca gambar lokal untuk PDF
        $getImageData = function ($image) {
            if (empty($image)) {
                return null;
            }

            // Menentukan lokasi file gambar
            if (
                str_starts_with($image, 'uploads/') ||
                str_starts_with($image, 'storage/')
            ) {
                $imagePath = public_path($image);
            } else {
                $imagePath = public_path('storage/' . $image);
            }

            // Memastikan file tersedia
            if (!file_exists($imagePath)) {
                return null;
            }

            $mime = mime_content_type($imagePath);

            // Hanya format gambar yang didukung
            if (!in_array($mime, [
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/bmp'
            ])) {
                return null;
            }

            $imageData = base64_encode(file_get_contents($imagePath));

            return 'data:' . $mime . ';base64,' . $imageData;
        };
    @endphp


    <!-- HEADER PERUSAHAAN -->
    <div class="header">

        <h2>CIKAL BAROKAH DIGITAL PRINTING</h2>

        @if($profile)
            <p>{{ $profile->address }}</p>

            <p>
                WhatsApp: {{ $profile->phone }}

                @if($profile->email)
                    | Email: {{ $profile->email }}
                @endif
            </p>
        @endif

        <h3>{{ $title }}</h3>

        <p>
            Tanggal Cetak: {{ date('d-m-Y H:i:s') }}
        </p>

    </div>


    <!-- ===================================== -->
    <!-- LAPORAN ARTIKEL -->
    <!-- ===================================== -->

    @if($type == 'artikel' || $type == 'semua')

        <div class="section-title">
            1. DATA ARTIKEL & BERITA
        </div>

        <table>
            <thead>
                <tr>
                    <th width="35">No</th>
                    <th width="100">Gambar</th>
                    <th>Judul Artikel</th>
                    <th>Slug</th>
                    <th width="120">Tanggal Publikasi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($articles as $index => $article)

                    <tr>
                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        <td class="text-center">
                            @php
                                $articleImage = $getImageData($article->image);
                            @endphp

                            @if($articleImage)
                                <img src="{{ $articleImage }}"
                                     class="report-image">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $article->title }}</td>

                        <td>{{ $article->slug }}</td>

                        <td>
                            {{ $article->published_at
                                ? $article->published_at->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data artikel.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    @endif


    <!-- ===================================== -->
    <!-- LAPORAN LAYANAN -->
    <!-- ===================================== -->

    @if($type == 'layanan' || $type == 'semua')

        <div class="section-title">
            2. DATA LAYANAN
        </div>

        <table>
            <thead>
                <tr>
                    <th width="40">No</th>
                    <th>Nama Layanan</th>
                    <th>Deskripsi</th>
                    <th width="100">Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($services as $index => $service)

                    <tr>
                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        <td>{{ $service->name }}</td>

                        <td>
                            {{ $service->description ?? '-' }}
                        </td>

                        <td>
                            {{ $service->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada data layanan.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    @endif


    <!-- ===================================== -->
    <!-- LAPORAN PRODUK -->
    <!-- ===================================== -->

    @if($type == 'produk' || $type == 'semua')

        <div class="section-title">
            3. DATA PRODUK
        </div>

        <table>
            <thead>
                <tr>
                    <th width="35">No</th>
                    <th width="100">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th width="120">Harga</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $index => $product)

                    <tr>
                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        <td class="text-center">
                            @php
                                $productImage = $getImageData($product->image);
                            @endphp

                            @if($productImage)
                                <img src="{{ $productImage }}"
                                     class="report-image">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>
                            {{ $product->description ?? '-' }}
                        </td>

                        <td>
                            {{ $product->price !== null
                                ? 'Rp ' . number_format((float) $product->price, 0, ',', '.')
                                : '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data produk.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    @endif


    <!-- ===================================== -->
    <!-- LAPORAN GALERI -->
    <!-- ===================================== -->

    @if($type == 'galeri' || $type == 'semua')

        <div class="section-title">
            4. DATA GALERI
        </div>

        <table>
            <thead>
                <tr>
                    <th width="35">No</th>
                    <th width="110">Foto</th>
                    <th>Nama Galeri</th>
                    <th width="150">Kategori</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($galleries as $index => $gallery)

                    <tr>
                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        <td class="text-center">
                            @php
                                $galleryImage = $getImageData($gallery->image);
                            @endphp

                            @if($galleryImage)
                                <img src="{{ $galleryImage }}"
                                     class="report-image">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $gallery->title }}</td>

                        <td>{{ $gallery->category }}</td>

                        <td>
                            {{ $gallery->description ?? '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data galeri.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    @endif


    <!-- FOOTER -->
    <div class="footer">

        <p>
            Dicetak melalui Admin Panel<br>
            <strong>Cikal Barokah Digital Printing</strong>
        </p>

    </div>

</body>
</html>
