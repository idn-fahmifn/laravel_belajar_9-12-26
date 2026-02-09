<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h3>Welcome.</h3>

    @if ($errors->any())
    <p>Terdapat error</p>
    <ul>
        {{-- looping pabila ada error --}}
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    @if (session('fail'))
        <p>{{ session('fail') }}</p>
    @endif


    <form action="{{ route('kirim-umur') }}" method="post">

        @csrf
        <div class="">
            <label for="">Nama Kamu</label>
            <input type="text" name="nama" required>
        </div>

        <div class="">
            <label for="">Umur Kamu</label>
            <input type="number" name="umur" required>
        </div>

        <div class="">
            <button type="submit">Masuk</button>
        </div>


    </form>
</body>

</html>
