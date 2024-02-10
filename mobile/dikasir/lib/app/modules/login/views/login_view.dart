import 'package:flutter/material.dart';
import 'package:carbon_icons/carbon_icons.dart';
import 'package:flutter_easyloading/flutter_easyloading.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../controllers/login_controller.dart';

class LoginView extends GetView<LoginController> {
  @override
  Widget build(BuildContext context) {
    final query = MediaQuery.of(context);
    print('textscalefactor: ${query.textScaleFactor}');
    print('devicePixelRatio: ${query.devicePixelRatio}');
    return MediaQuery(
      data: query.copyWith(
          textScaleFactor: query.textScaleFactor.clamp(1.0, 1.15)),
      child: Scaffold(
          body: Stack(
        children: [
          Container(
            height: MediaQuery.of(context).size.height,
            decoration: BoxDecoration(
              image: DecorationImage(
                image: AssetImage(
                    'assets/TefaBakery.jpg'), // Ganti dengan path gambar latar belakang Anda
                fit: BoxFit.cover, // Sesuaikan sesuai kebutuhan Anda
              ),
            ),
          ),
          Container(
            height: MediaQuery.of(context).size.height,
            width: MediaQuery.of(context).size.width,
            color: Colors.black26,
            child: Align(
              alignment: Alignment.bottomCenter,
              child: Padding(
                padding: const EdgeInsets.only(bottom: 15),
                child: Text(
                  'Copy Right By JTI Nova',
                  style: TextStyle(
                    color: Colors
                        .white, // Sesuaikan warna teks dengan kebutuhan Anda
                    fontSize:
                        15.0, // Sesuaikan ukuran teks dengan kebutuhan Anda
                  ),
                ),
              ),
            ),
          ),
          Center(
            child: SingleChildScrollView(
              child: Padding(
                padding: const EdgeInsets.fromLTRB(200, 0, 200, 0),
                child: Container(
                  padding: EdgeInsets.all(20),
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(20),
                    border: Border.all(
                      color: Colors.white70,
                    ),
                    color: Colors.white60,
                    boxShadow: [
                      BoxShadow(
                        color: Colors.white60,
                        offset: Offset(4, 4),
                        blurRadius: 100,
                      ),
                    ],
                  ),
                  child: Column(
                    children: <Widget>[
                      SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Text(
                            "L",
                            style: GoogleFonts.greatVibes(
                                textStyle: TextStyle(
                                    fontSize: 30, fontWeight: FontWeight.bold)),
                          ),
                          SizedBox(
                            width: 3,
                          ),
                          Text(
                            "ogin ke akun anda",
                            style: GoogleFonts.poppins(
                                textStyle: TextStyle(
                                    fontSize: 25, fontWeight: FontWeight.w300)),
                          ),
                        ],
                      ),
                      SizedBox(height: 25),
                      Padding(
                        padding: const EdgeInsets.fromLTRB(70, 0, 70, 0),
                        child: TextField(
                          controller: controller.emailController,
                          style: TextStyle(color: Colors.white),
                          decoration: InputDecoration(
                            filled: true,
                            fillColor: Colors.black38,
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(20.0),
                              borderSide: BorderSide(color: Colors.black),
                            ),
                            hintText: 'Email@gmail.com',
                            hintStyle: TextStyle(color: Colors.white70),
                            suffixIcon: Icon(
                              CarbonIcons.user_avatar,
                              color: Colors.white,
                            ),
                          ),
                        ),
                      ),
                      SizedBox(height: 20),
                      Obx(
                        () => Padding(
                          padding: const EdgeInsets.fromLTRB(70, 0, 70, 0),
                          child: TextField(
                            controller: controller.passwordController,
                            style: TextStyle(color: Colors.white),
                            decoration: InputDecoration(
                              filled: true,
                              fillColor: Colors.black38,
                              border: OutlineInputBorder(
                                borderRadius: BorderRadius.circular(20.0),
                                borderSide: BorderSide(color: Colors.black),
                              ),
                              hintText: 'Password',
                              hintStyle: TextStyle(color: Colors.white70),
                              suffixIcon: IconButton(
                                icon: Icon(
                                  controller.obscureText.value
                                      ? CarbonIcons.view_off
                                      : CarbonIcons.view,
                                  color: Colors.white,
                                ),
                                onPressed: () {
                                  controller.toggleObscureText();
                                },
                              ),
                            ),
                            obscureText: controller.obscureText.value,
                          ),
                        ),
                      ),
                      SizedBox(height: 40),
                      SizedBox(
                        width: 400,
                        height: 40,
                        child: Padding(
                          padding: const EdgeInsets.fromLTRB(130, 0, 130, 0),
                          child: ElevatedButton(
                            style: ElevatedButton.styleFrom(
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(30.0),
                              ),
                              backgroundColor: Colors.black54,
                            ),
                            onPressed: () async {
                              SharedPreferences sharedPreferences =
                                  await SharedPreferences.getInstance();
                              await EasyLoading.show(
                                status: 'loading...',
                                maskType: EasyLoadingMaskType.black,
                              );
                              String? token =
                                  sharedPreferences.getString('tokenFcm');
                              print("login clicked");
                              print("inifcm$token");
                              controller.login(controller.emailController.text,
                                  controller.passwordController.text, token!);
                            },
                            child: const Text(
                              "Login",
                              style: TextStyle(color: Colors.white),
                            ),
                          ),
                        ),
                      ),
                      SizedBox(height: 20),
                    ],
                  ),
                ),
              ),
            ),
          ),
        ],
      )),
    );
  }
}

class CurvedClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    var path = Path();
    path.lineTo(0, size.height - 100);
    path.quadraticBezierTo(
        size.width / 4, size.height, size.width / 2, size.height);
    path.quadraticBezierTo(size.width - (size.width / 4), size.height,
        size.width, size.height - 100);
    path.lineTo(size.width, 0);
    path.close();
    return path;
  }

  @override
  bool shouldReclip(CustomClipper<Path> oldClipper) => false;
}
