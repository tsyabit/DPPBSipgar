import 'package:flutter/material.dart';
import 'pembayaran_page.dart';

class WisataPage extends StatelessWidget {
  final Map<String, dynamic>? wisata;

  const WisataPage({super.key, this.wisata});

  // DATA WISATA
  static const List<Map<String, dynamic>> daftarWisata = [
    {
      'title': 'Gunung Papandayan',
      'image': 'assets/images/papandayan.jpg',
      'desc': 'Gunung api yang terkenal dengan kawah dan hutan matinya yang eksotis.',
      'harga': 35000.0,
      'lokasi': 'Cisurupan',
    },
    {
      'title': 'Situ Bagendit',
      'image': 'assets/images/situbagendit.jpg',
      'desc': 'Wisata danau keluarga dengan pemandangan pegunungan yang asri.',
      'harga': 20000.0,
      'lokasi': 'Banyuresmi',
    },
    {
      'title': 'Darajat Pass',
      'image': 'assets/images/darajat.jpg',
      'desc': 'Pemandian air panas dengan fasilitas waterpark di ketinggian.',
      'harga': 30000.0,
      'lokasi': 'Pasirwangi',
    },
    {
      'title': 'Pantai Santolo',
      'image': 'assets/images/santolo.jpg',
      'desc': 'Pantai dengan pasir putih dan jembatan tua peninggalan Belanda.',
      'harga': 25000.0,
      'lokasi': 'Cikelet',
    },
  ];

  @override
  Widget build(BuildContext context) {
    return wisata == null ? _buildList(context) : _buildDetail(context);
  }

  // ================= LIST MODE =================
  Widget _buildList(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Destinasi Wisata'),
        backgroundColor: Colors.green,
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: daftarWisata.length,
        itemBuilder: (context, index) {
          final item = daftarWisata[index];
          return GestureDetector(
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (_) => WisataPage(wisata: item)),
              );
            },
            child: Card(
              margin: const EdgeInsets.only(bottom: 16),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(15),
              ),
              elevation: 4,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  ClipRRect(
                    borderRadius: const BorderRadius.vertical(
                      top: Radius.circular(15),
                    ),
                    child: Image.asset(
                      item['image'],
                      height: 180,
                      width: double.infinity,
                      fit: BoxFit.cover,
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.all(12),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          item['title'],
                          style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const SizedBox(height: 5),
                        Text(
                          item['lokasi'],
                          style: const TextStyle(color: Colors.grey),
                        ),
                        const SizedBox(height: 8),
                        Text(
                          item['desc'],
                          maxLines: 2,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  // ================= DETAIL MODE =================
  Widget _buildDetail(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(wisata!['title']),
        backgroundColor: Colors.green,
      ),
      body: SingleChildScrollView(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Image.asset(
              wisata!['image'],
              height: 250,
              width: double.infinity,
              fit: BoxFit.cover,
            ),
            Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    wisata!['title'],
                    style: const TextStyle(
                      fontSize: 22,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 6),
                  Row(
                    children: [
                      const Icon(
                        Icons.location_on,
                        size: 16,
                        color: Colors.grey,
                      ),
                      const SizedBox(width: 4),
                      Text(wisata!['lokasi']),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Text(wisata!['desc'], style: const TextStyle(fontSize: 16)),
                  const SizedBox(height: 20),
                  Text(
                    "Harga: Rp ${wisata!['harga'].toInt()}",
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: Colors.green,
                    ),
                  ),
                  const SizedBox(height: 20),
                  SizedBox(
                    width: double.infinity,
                    height: 45,
                    child: ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.green,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(10),
                        ),
                      ),
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (_) => PembayaranPage(
                              itemName: wisata!['title'],
                              category: 'Tiket Wisata',
                              price: wisata!['harga'],
                            ),
                          ),
                        );
                      },
                      child: const Text(
                        'Pesan Tiket Sekarang',
                        style: TextStyle(fontWeight: FontWeight.bold),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
