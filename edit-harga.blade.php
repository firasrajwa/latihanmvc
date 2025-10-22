<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Harga Produk</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #ff9a9e, #fad0c4);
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
      margin-bottom: 20px;
      font-weight: 700;
      font-size: 24px;
      letter-spacing: 0.5px;
    }

    p {
      margin: 6px 0;
      font-size: 15px;
    }

    b {
      color: #fff;
      font-weight: 600;
    }

    label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      margin-top: 20px;
      margin-bottom: 6px;
      color: #f5f5f5;
    }

    input[type="number"] {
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

    input:focus {
      background: rgba(255,255,255,0.3);
      box-shadow: 0 0 8px rgba(255,255,255,0.5);
    }

    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(90deg, #FF6A88, #FF99AC);
      color: #fff;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 4px 15px rgba(255,105,135,0.3);
    }

    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255,105,135,0.5);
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
    <h2>💰 Ubah Harga Produk</h2>

    <p>Nama Produk: <b>Laptop ASUS</b></p>
    <p>Kategori: <b>Elektronik</b></p>
    <p>Harga Saat Ini: <b>Rp5.000.000</b></p>

    <form action="/produk/update-harga" method="POST">
      @csrf
      @method('PATCH')
      
      <label for="harga">Harga Baru</label>
      <input type="number" id="harga" name="harga" value="5000000" required>

      <button type="submit">🔄 Perbarui Harga</button>
    </form>
    <div class="footer">© 2025 ProdukStore • Update Harga</div>
  </div>
</body>
</html>
