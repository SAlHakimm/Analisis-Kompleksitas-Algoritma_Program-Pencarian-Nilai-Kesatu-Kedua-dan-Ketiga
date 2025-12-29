<!DOCTYPE html>
<html>
<head>
    <title>Perbandingan Iteratif vs Rekursif</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .container { max-width: 800px; margin: auto; }
        input[type=text] { width: 100%; padding: 10px; margin-top: 10px; }
        button { padding: 10px 20px; margin-top: 15px; cursor: pointer; }
        .box { margin-top: 25px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        h3 { margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Analisis Algoritma Iteratif & Rekursif</h1>
    <p>Masukkan kumpulan angka (pisahkan dengan koma):</p>

    <form method="POST" action="{{ route('algorithm.process') }}">
        @csrf
        <input type="text" name="numbers" placeholder="Contoh: 10, 5, 20, 30, 15" required>

        <button type="submit">Proses</button>
    </form>

    @isset($iteratif)
    <div class="box">
        <h3>Hasil Iteratif</h3>
        <p>Terbesar 1: {{ $iteratif[0] }}</p>
        <p>Terbesar 2: {{ $iteratif[1] }}</p>
        <p>Terbesar 3: {{ $iteratif[2] }}</p>
        <p><b>Waktu:</b> {{ number_format($timeIter, 6) }} ms</p>
    </div>

    <div class="box">
        <h3>Hasil Rekursif</h3>
        <p>Terbesar 1: {{ $rekursif[0] }}</p>
        <p>Terbesar 2: {{ $rekursif[1] }}</p>
        <p>Terbesar 3: {{ $rekursif[2] }}</p>
        <p><b>Waktu:</b> {{ number_format($timeRec, 6) }} ms</p>
    </div>

    <div class="box">
        <h3>Array Input</h3>
        {{ implode(', ', $numbers) }}
    </div>
    @endisset

</div>
</body>
</html>
