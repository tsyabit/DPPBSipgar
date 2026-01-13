import 'package:flutter/material.dart';
import 'loginpage.dart';
import 'registerpage.dart';
import 'homepage.dart';
import 'penyediawisata.dart';
import 'penyediapenginapan.dart';
import 'penyediatourguide.dart';
import 'wisata_page.dart';
import 'penginapan_page.dart';
import 'tour_guide_page.dart';

void main() {
  runApp(MyApp());
}

class MyApp extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'Wisata Garut',
      home: LoginPage(),
    );
  }
}
