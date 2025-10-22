<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data Produk</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      min-height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 20px;
      padding: 40px 35px;
      width: 380px;
      color: #fff;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
      font-size: 24px;
      letter-spacing: 0.5px;
    }

    label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 6px;
      color: #f5f5f5;
    }

    input[type="text"],
    input[type="number"],
    select {
      width: 100%;
      padding: 10px 12px;
      border: none;
      border-radius: 10px;
      font-size: 14px;
      background: rgba(255,255,255,0.2);
      color: #fff;
      outline: none;
      margin-bottom: 20px;
      transition: all 0.2s;
    }

    input::placeholder {
      color: rgba(255,255,255,0.7);
    }

    input:focus, select:focus {
      background: rgba(255,255,255,0.3);
      box-shadow: 0 0 8px rgba(255,255,255,0.5);
    }

    option {
      color: #333;
    }

    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(90deg, #00DBDE, #FC00FF);
      color: #fff;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(252,0,255,0.3);
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(252,0,255,0.5);
    }

    .footer {
      text-align: center;
      font-size: 12px;
      opacity: 0.8;
      margin-top: 18px;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>🛠 Edit Data Produk</h2>
    <form action="/produk/update" method="POST">
      @csrf
      @method('PUT')
      
      <label for="nama">Nama Produk</label>
      <input type="text" id="nama" name="nama" value="Laptop Lama" placeholder="Masukkan nama produk" required>

      <label for="harga">Harga Produk</label>
      <input type="number" id="harga" name="harga" value="5000000" placeholder="Masukkan harga produk" required>

      <label for="kategori">Kategori</label>
      <select id="kategori" name="kategori" required>
        <option value="Elektronik" selected>Elektronik</option>
        <option value="Makanan">Makanan</option>
        <option value="Minuman">Minuman</option>
      </select>

      <button type="submit">💾 Perbarui Data</button>
    </form>
    <div class="footer">© 2025 ProdukStore • Edit Mode</div>
  </div>
</body>
</html>
