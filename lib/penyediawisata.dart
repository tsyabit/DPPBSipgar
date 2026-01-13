import 'package:flutter/material.dart';

class WisataPage extends StatefulWidget {
  const WisataPage({super.key});

  @override
  State<WisataPage> createState() => _WisataPageState();
}

class _WisataPageState extends State<WisataPage> {
  // Data list wisata yang dikelola secara dinamis
  final List<Map<String, dynamic>> wisataList = [
    {
      'nama': 'Gunung Papandayan',
      'kategori': 'Alam & Pegunungan',
      'gambar': 'assets/images/papandayan.webp',
    },
    {
      'nama': 'Pantai Santolo',
      'kategori': 'Pantai & Laut',
      'gambar': 'assets/images/santolo.webp',
    },
  ];

  void _tambahWisata() {
    setState(() {
      wisataList.add({
        'nama': 'Objek Wisata Baru ${wisataList.length + 1}',
        'kategori': 'Destinasi Umum',
        'gambar': '', // Memicu placeholder
      });
    });

    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(
        content: Text("Destinasi berhasil ditambahkan"),
        backgroundColor: Colors.green,
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  void _hapusWisata(int index) {
    final deletedItem = wisataList[index]['nama'];
    setState(() {
      wisataList.removeAt(index);
    });

    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text("$deletedItem dihapus"),
        backgroundColor: Colors.redAccent,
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
          'Dashboard Wisata',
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
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: wisataList.isEmpty
          ? _buildEmptyState()
          : ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: wisataList.length,
              itemBuilder: (context, index) {
                final item = wisataList[index];
                return _buildWisataCard(item, index);
              },
            ),
      floatingActionButton: FloatingActionButton(
        backgroundColor: Colors.green,
        foregroundColor: Colors.white,
        onPressed: _tambahWisata,
        child: const Icon(Icons.add),
      ),
    );
  }

  Widget _buildWisataCard(Map<String, dynamic> item, int index) {
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.04),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: ListTile(
        contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        leading: ClipRRect(
          borderRadius: BorderRadius.circular(12),
          child: Container(
            width: 60,
            height: 60,
            color: Colors.green.withOpacity(0.1),
            child: item['gambar'].isNotEmpty
                ? Image.asset(item['gambar'], fit: BoxFit.cover)
                : const Icon(Icons.landscape_rounded, color: Colors.green),
          ),
        ),
        title: Text(
          item['nama'],
          style: const TextStyle(
            fontWeight: FontWeight.bold,
            fontSize: 16,
            color: Color(0xFF2D3436),
          ),
        ),
        subtitle: Text(
          item['kategori'],
          style: const TextStyle(color: Colors.grey, fontSize: 13),
        ),
        trailing: IconButton(
          icon: const Icon(
            Icons.delete_outline_rounded,
            color: Colors.redAccent,
          ),
          onPressed: () => _hapusWisata(index),
        ),
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            Icons.map_outlined,
            size: 80,
            color: Colors.grey.withOpacity(0.5),
          ),
          const SizedBox(height: 16),
          const Text(
            "Belum ada destinasi wisata",
            style: TextStyle(color: Colors.grey, fontSize: 16),
          ),
        ],
      ),
    );
  }
}
