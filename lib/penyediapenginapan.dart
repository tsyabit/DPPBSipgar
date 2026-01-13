import 'package:flutter/material.dart';
import 'pembayaran_page.dart';

class PenginapanPage extends StatefulWidget {
  const PenginapanPage({super.key});

  @override
  State<PenginapanPage> createState() => _PenginapanPageState();
}

class _PenginapanPageState extends State<PenginapanPage> {
  // Menggunakan list objek Map agar data lebih kaya (seperti pada versi modern sebelumnya)
  // namun mendukung penambahan dinamis sesuai logika dashboard yang Anda berikan.
  final List<Map<String, dynamic>> penginapanList = [
    {
      'nama': 'Hotel Harmoni Garut',
      'lokasi': 'Tarogong Kaler',
      'harga_display': 'Rp 350.000 / malam',
      'harga_angka': 350000.0,
      'rating': 4.7,
      'gambar': 'assets/images/hotelharmoni.webp',
    },
    {
      'nama': 'Villa Cipanas Indah',
      'lokasi': 'Cipanas',
      'harga_display': 'Rp 500.000 / malam',
      'harga_angka': 500000.0,
      'rating': 4.8,
      'gambar': 'assets/images/villacipanas.webp',
    },
    {
      'nama': 'Kampung Sumber Alam',
      'lokasi': 'Cipanas',
      'harga_display': 'Rp 650.000 / malam',
      'harga_angka': 650000.0,
      'rating': 5.0,
      'gambar': 'assets/images/kampungsumber.jpg',
    },
  ];

  // Logika penambahan data dari DashboardPenginapan yang diintegrasikan
  void _tambahPenginapanBaru() {
    setState(() {
      penginapanList.add({
        'nama': 'Penginapan Baru ${penginapanList.length + 1}',
        'lokasi': 'Lokasi Baru',
        'harga_display': 'Rp 250.000 / malam',
        'harga_angka': 250000.0,
        'rating': 0.0,
        'gambar': '', // Memicu placeholder icon bed/hotel
      });
    });

    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(
        content: Text("Data penginapan berhasil ditambahkan"),
        backgroundColor: Colors.green,
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8F9FA),
      appBar: AppBar(
        title: const Text(
          'Dashboard Penginapan',
          style: TextStyle(
            color: Color(0xFF2D3436),
            fontWeight: FontWeight.bold,
          ),
        ),
        backgroundColor: Colors.white,
        elevation: 0,
        centerTitle: true,
        leading: IconButton(
          icon: const Icon(
            Icons.arrow_back_ios_new,
            color: Colors.black,
            size: 20,
          ),
          onPressed: () {
            // Memperbaiki navigasi agar sesuai dengan nama class yang ada
            Navigator.pop(context);
          },
        ),
      ),
      body: ListView.builder(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
        itemCount: penginapanList.length,
        itemBuilder: (context, index) {
          final p = penginapanList[index];
          return PenginapanCard(data: p);
        },
      ),
      floatingActionButton: FloatingActionButton(
        backgroundColor: Colors.green,
        foregroundColor: Colors.white,
        onPressed: _tambahPenginapanBaru,
        child: const Icon(Icons.add),
      ),
    );
  }
}

class PenginapanCard extends StatelessWidget {
  final Map<String, dynamic> data;
  const PenginapanCard({super.key, required this.data});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.symmetric(vertical: 10),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.04),
            blurRadius: 15,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Stack(
            children: [
              ClipRRect(
                borderRadius: const BorderRadius.vertical(
                  top: Radius.circular(20),
                ),
                child: data['gambar'].isNotEmpty
                    ? Image.asset(
                        data['gambar'],
                        height: 200,
                        width: double.infinity,
                        fit: BoxFit.cover,
                        errorBuilder: (context, error, stackTrace) =>
                            _buildPlaceholder(),
                      )
                    : _buildPlaceholder(),
              ),
              if (data['rating'] > 0)
                Positioned(
                  top: 12,
                  right: 12,
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 10,
                      vertical: 6,
                    ),
                    decoration: BoxDecoration(
                      color: Colors.white.withOpacity(0.9),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Row(
                      children: [
                        const Icon(
                          Icons.star_rounded,
                          color: Colors.orange,
                          size: 18,
                        ),
                        const SizedBox(width: 4),
                        Text(
                          '${data['rating']}',
                          style: const TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 13,
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
            ],
          ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  data['nama'],
                  style: const TextStyle(
                    fontWeight: FontWeight.w800,
                    fontSize: 18,
                    color: Color(0xFF2D3436),
                  ),
                ),
                const SizedBox(height: 6),
                Row(
                  children: [
                    const Icon(
                      Icons.location_on_rounded,
                      size: 16,
                      color: Colors.green,
                    ),
                    const SizedBox(width: 4),
                    Text(
                      data['lokasi'],
                      style: const TextStyle(color: Colors.grey, fontSize: 14),
                    ),
                  ],
                ),
                const Padding(
                  padding: EdgeInsets.symmetric(vertical: 12),
                  child: Divider(color: Color(0xFFF1F3F5), thickness: 1),
                ),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          "Mulai dari",
                          style: TextStyle(fontSize: 12, color: Colors.grey),
                        ),
                        Text(
                          data['harga_display'],
                          style: const TextStyle(
                            fontWeight: FontWeight.w900,
                            fontSize: 16,
                            color: Colors.green,
                          ),
                        ),
                      ],
                    ),
                    ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.green,
                        foregroundColor: Colors.white,
                        elevation: 0,
                        padding: const EdgeInsets.symmetric(
                          horizontal: 24,
                          vertical: 12,
                        ),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                        ),
                      ),
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (_) => PembayaranPage(
                              itemName: data['nama'],
                              category: "Penginapan",
                              price: data['harga_angka'],
                            ),
                          ),
                        );
                      },
                      child: const Text(
                        'Booking',
                        style: TextStyle(fontWeight: FontWeight.bold),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPlaceholder() {
    return Container(
      height: 200,
      width: double.infinity,
      color: const Color(0xFFF1F3F5),
      child: const Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.bed_rounded, size: 50, color: Colors.green),
          SizedBox(height: 8),
          Text(
            "Kelola kamar",
            style: TextStyle(color: Colors.grey, fontSize: 12),
          ),
        ],
      ),
    );
  }
}
