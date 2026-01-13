import 'package:flutter/material.dart';
import 'pembayaran_page.dart';

class TourGuidePage extends StatelessWidget {
  const TourGuidePage({super.key});

  final List<Map<String, dynamic>> guideList = const [
    {
      'nama': 'Kang Asep',
      'pengalaman': '5 Tahun',
      'bahasa': ['Indonesia', 'Sunda', 'Inggris'],
      'harga_display': 'Rp 250.000 / hari',
      'harga_angka': 250000.0,
      'rating': 4.9,
      'foto': 'assets/images/guide1.webp',
    },
    {
      'nama': 'Teh Siti',
      'pengalaman': '3 Tahun',
      'bahasa': ['Indonesia', 'Jepang', 'Inggris'],
      'harga_display': 'Rp 200.000 / hari',
      'harga_angka': 200000.0,
      'rating': 4.8,
      'foto': 'assets/images/guide2.webp',
    },
    {
      'nama': 'Pak Haji Udin',
      'pengalaman': '8 Tahun',
      'bahasa': ['Indonesia', 'Arab'],
      'harga_display': 'Rp 300.000 / hari',
      'harga_angka': 300000.0,
      'rating': 5.0,
      'foto': 'assets/images/guide3.webp',
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Tour Guide Garut'),
        backgroundColor: Colors.orange,
        foregroundColor: Colors.white,
      ),
      body: ListView.builder(
        padding: const EdgeInsets.only(top: 10),
        itemCount: guideList.length,
        itemBuilder: (context, index) {
          final g = guideList[index];
          return TourGuideCard(data: g);
        },
      ),
    );
  }
}

class TourGuideCard extends StatelessWidget {
  final Map<String, dynamic> data;
  const TourGuideCard({super.key, required this.data});

  @override
  Widget build(BuildContext context) {
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      elevation: 4,
      child: Padding(
        padding: const EdgeInsets.all(15),
        child: Column(
          children: [
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                CircleAvatar(
                  radius: 40,
                  backgroundColor: Colors.orange.withOpacity(0.2),
                  backgroundImage: AssetImage(data['foto']),
                  onBackgroundImageError: (_, __) => const Icon(Icons.person, size: 40),
                ),
                const SizedBox(width: 15),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        data['nama'],
                        style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      const SizedBox(height: 2),
                      Text('Pengalaman: ${data['pengalaman']}', 
                           style: const TextStyle(color: Colors.grey, fontSize: 13)),
                      const SizedBox(height: 5),
                      
                      // Chip Bahasa
                      Wrap(
                        spacing: 5,
                        children: (data['bahasa'] as List<String>).map((lang) {
                          return Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                            decoration: BoxDecoration(
                              color: Colors.blue.withOpacity(0.1),
                              borderRadius: BorderRadius.circular(5),
                            ),
                            child: Text(
                              lang,
                              style: const TextStyle(fontSize: 11, color: Colors.blue, fontWeight: FontWeight.bold),
                            ),
                          );
                        }).toList(),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const Divider(height: 25),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("Harga Jasa:", style: TextStyle(fontSize: 12, color: Colors.grey)),
                    Text(
                      data['harga_display'],
                      style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.green, fontSize: 16),
                    ),
                  ],
                ),
                ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.orange,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                  ),
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (_) => PembayaranPage(
                          itemName: "Jasa Guide: ${data['nama']}",
                          category: "Tour Guide",
                          price: data['harga_angka'],
                        ),
                      ),
                    );
                  },
                  child: const Text('Booking Now'),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}