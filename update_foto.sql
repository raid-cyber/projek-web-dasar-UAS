-- Pasang foto pada database yang sudah ada (data lain tidak dihapus)
USE db_umkm_2511102441255;

UPDATE produk SET foto = 'keripik-pisang-madu.jpg' WHERE nama_produk = 'Keripik Pisang Madu';
UPDATE produk SET foto = 'amplang-tenggiri.jpg' WHERE nama_produk = 'Amplang Ikan Tenggiri';
UPDATE produk SET foto = 'kopi-robusta.jpg' WHERE nama_produk = 'Kopi Robusta Sangrai';
UPDATE produk SET foto = 'teh-rosella.jpg' WHERE nama_produk = 'Teh Rosella Kering';
UPDATE produk SET foto = 'tas-rotan.jpg' WHERE nama_produk = 'Tas Anyaman Rotan';
UPDATE produk SET foto = 'kain-batik.jpg' WHERE nama_produk = 'Kain Batik Cap 2 Meter';
