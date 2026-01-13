import 'package:flutter/material.dart';
import 'homepage.dart';
import 'penyediawisata.dart';
import 'penyediapenginapan.dart';
import 'penyediatourguide.dart';
import 'registerpage.dart';

class LoginPage extends StatefulWidget {
  const LoginPage({super.key});

  @override
  State<LoginPage> createState() => _LoginPageState();
}

class _LoginPageState extends State<LoginPage> {
  String role = 'pengunjung';
  bool _isObscure = true;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      // Menggunakan background putih bersih atau abu-abu sangat muda
      backgroundColor: const Color(0xFFF8F9FA),
      body: Stack(
        children: [
          // Aksen dekorasi di latar belakang (Lingkaran Hijau Lembut)
          Positioned(
            top: -100,
            right: -100,
            child: CircleAvatar(
              radius: 150,
              backgroundColor: Colors.green.withOpacity(0.05),
            ),
          ),

          Center(
            child: SingleChildScrollView(
              padding: const EdgeInsets.symmetric(horizontal: 30),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  /// ================= LOGO & JUDUL =================
                  Container(
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(25),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withOpacity(0.05),
                          blurRadius: 20,
                          offset: const Offset(0, 10),
                        ),
                      ],
                    ),
                    padding: const EdgeInsets.all(15),
                    child: Image.asset('assets/images/logo.jpeg', height: 80),
                  ),
                  const SizedBox(height: 24),
                  const Text(
                    'Smart City Kota Garut',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      fontSize: 24,
                      fontWeight: FontWeight.w900,
                      color: Color(0xFF2D3436),
                      letterSpacing: 0.5,
                    ),
                  ),
                  const Text(
                    'Eksplorasi Pariwisata by Sasenana Group',
                    style: TextStyle(fontSize: 14, color: Colors.grey),
                  ),

                  const SizedBox(height: 40),

                  /// ================= FORM LOGIN =================
                  Container(
                    padding: const EdgeInsets.all(24),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(30),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withOpacity(0.03),
                          blurRadius: 20,
                          offset: const Offset(0, 10),
                        ),
                      ],
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'Masuk',
                          style: TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                            color: Color(0xFF2D3436),
                          ),
                        ),
                        const SizedBox(height: 20),

                        _buildTextField(
                          label: 'Alamat Email',
                          icon: Icons.email_outlined,
                          hint: 'nama@email.com',
                        ),
                        const SizedBox(height: 16),

                        _buildTextField(
                          label: 'Kata Sandi',
                          icon: Icons.lock_outline,
                          hint: '••••••••',
                          isPassword: true,
                        ),
                        const SizedBox(height: 16),

                        _buildRoleDropdown(),

                        const SizedBox(height: 30),

                        /// BUTTON LOGIN
                        SizedBox(
                          width: double.infinity,
                          height: 55,
                          child: ElevatedButton(
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Colors.green,
                              foregroundColor: Colors.white,
                              elevation: 0,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(15),
                              ),
                            ),
                            onPressed: _handleLogin,
                            child: const Text(
                              'Masuk ke Akun',
                              style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),

                  const SizedBox(height: 24),

                  /// ================= REGISTER =================
                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Text(
                        'Belum punya akun? ',
                        style: TextStyle(color: Colors.grey),
                      ),
                      TextButton(
                        onPressed: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(builder: (_) => RegisterPage()),
                          );
                        },
                        child: const Text(
                          'Daftar Sekarang',
                          style: TextStyle(
                            color: Colors.green,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildTextField({
    required String label,
    required IconData icon,
    required String hint,
    bool isPassword = false,
  }) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: const TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w600,
            color: Colors.black87,
          ),
        ),
        const SizedBox(height: 8),
        TextField(
          obscureText: isPassword ? _isObscure : false,
          decoration: InputDecoration(
            hintText: hint,
            hintStyle: TextStyle(color: Colors.grey.shade400, fontSize: 14),
            prefixIcon: Icon(icon, color: Colors.green, size: 20),
            suffixIcon: isPassword
                ? IconButton(
                    icon: Icon(
                      _isObscure ? Icons.visibility_off : Icons.visibility,
                      size: 20,
                      color: Colors.grey,
                    ),
                    onPressed: () => setState(() => _isObscure = !_isObscure),
                  )
                : null,
            filled: true,
            fillColor: const Color(0xFFF1F3F5),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(15),
              borderSide: BorderSide.none,
            ),
            contentPadding: const EdgeInsets.symmetric(vertical: 16),
          ),
        ),
      ],
    );
  }

  Widget _buildRoleDropdown() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Text(
          'Masuk Sebagai',
          style: TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w600,
            color: Colors.black87,
          ),
        ),
        const SizedBox(height: 8),
        DropdownButtonFormField<String>(
          value: role,
          icon: const Icon(Icons.expand_more_rounded, color: Colors.grey),
          items:
              [
                    {'value': 'pengunjung', 'label': 'Pengunjung / Wisatawan'},
                    {'value': 'wisata', 'label': 'Penyedia Destinasi'},
                    {'value': 'penginapan', 'label': 'Penyedia Penginapan'},
                    {'value': 'guide', 'label': 'Tour Guide'},
                  ]
                  .map(
                    (e) => DropdownMenuItem(
                      value: e['value'],
                      child: Text(
                        e['label']!,
                        style: const TextStyle(fontSize: 14),
                      ),
                    ),
                  )
                  .toList(),
          onChanged: (value) => setState(() => role = value!),
          decoration: InputDecoration(
            prefixIcon: const Icon(
              Icons.supervised_user_circle_outlined,
              color: Colors.green,
              size: 20,
            ),
            filled: true,
            fillColor: const Color(0xFFF1F3F5),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(15),
              borderSide: BorderSide.none,
            ),
            contentPadding: const EdgeInsets.symmetric(
              vertical: 16,
              horizontal: 12,
            ),
          ),
        ),
      ],
    );
  }

  void _handleLogin() {
    if (role == 'pengunjung') {
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (_) => const HomePage()),
      );
    } else if (role == 'wisata') {
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (_) => WisataPage()),
      );
    } else if (role == 'penginapan') {
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (_) => PenginapanPage()),
      );
    } else {
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (_) => const GuidePage()),
      );
    }
  }
}
