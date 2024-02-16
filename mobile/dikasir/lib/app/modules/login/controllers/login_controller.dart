import 'package:flutter/material.dart';
import 'package:flutter_easyloading/flutter_easyloading.dart';
import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../data/providers/login_provider.dart';
import '../../fcm/fcm.dart';

class LoginController extends GetxController {
  //TODO: Implement LoginController

  final loginProvider = LoginProvider().obs;
  final RxBool obscureText = true.obs;
  final RxBool isLoading = false.obs;
  final TextEditingController emailController = TextEditingController();
  final TextEditingController passwordController = TextEditingController();

  @override
  Future<void> onInit() async {
    super.onInit();
    FcmService fcmService = FcmService();
    var token = await fcmService.getDeviceToken();
    // save token ketika login view di render
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    sharedPreferences.setString('tokenFcm', token);
  }

  @override
  void onReady() {
    super.onReady();
  }

  @override
  void onClose() {}

  void toggleObscureText() {
    obscureText.value = !obscureText.value;
  }

  Future<void> login(String email, String password, String fcmToken) async {
    try {
      final response =
          await loginProvider.value.loginWaiter(email, password, fcmToken);

      if (response.statusCode == 200) {
        SharedPreferences prefs = await SharedPreferences.getInstance();
        String? token = prefs.getString('token');
        String? role = prefs.getString('role');

        if (role == "waiter") {
          print("b");
          Future.delayed(Duration(seconds: 2), () {
            Get.offAllNamed('/navigation');
          });
        } else if (role == "chef") {
          print("a");
          Future.delayed(Duration(seconds: 2), () {
            Get.offAllNamed('/navigation-chef');
          });
        }
      } else {
        EasyLoading.dismiss();
        Get.snackbar(
          'Login Gagal',
          'Username atau Password salah',
          backgroundColor: Colors.red, // Warna latar belakang
          colorText: Colors.white, // Warna teks
          duration: Duration(seconds: 2), // Durasi Snackbar
          snackPosition: SnackPosition.BOTTOM, // Posisi Snackbar
        );
      }
    } catch (error) {
      EasyLoading.dismiss();
      // Tangani pengecualian di sini, jika diperlukan
      print('An error occurred: $error');
    } finally {}
  }
}
