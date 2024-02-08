// ignore_for_file: unused_local_variable

import 'dart:convert';
import 'dart:ffi';
import 'package:dikasir/app/data/providers/services.dart';
import 'package:get/get.dart';

import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class LoginProvider extends GetxController {
  RxBool isKantinActive = false.obs;

  Future<http.Response> loginWaiter(
      String email, String password, String fcmToken) async {
    final Map<String, String> requestBody = {
      'email': email,
      'password': password,
      'token_fcm': fcmToken,
    };
    final response = await http.post(Uri.parse(Api.signIn), body: requestBody);
    if (response.statusCode == 200) {
      // Parse the JSON response
      final jsonResponse = jsonDecode(response.body);
      // Extract the "token" from the JSON
      final idWaiter =
          jsonResponse['data']['id'].toString(); // Convert to String
      final token = jsonResponse['data']['token']; // Convert to String
      final name = jsonResponse['data']['name']; // Convert to String
      final email = jsonResponse['data']['email']; // Convert to String
      final role = jsonResponse['data']['role']; // Convert to String

      // Save token to SharedPreferences
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('token', token);
      await prefs.setString('id_waiter', idWaiter);
      await prefs.setString('name_waiter', name);
      await prefs.setString('role', role);
      saveTokenToSharedPreferencess(idWaiter, name, email);
      print(token);

      return response;
    } else {
      // Handle errors in login
      final jsonResponse = jsonDecode(response.body);
      final errorMessage = jsonResponse['data'];

      print('${response.body}');

      if (errorMessage == "Akun anda tidak mendapatkan akses") {
        Get.snackbar(
          'Gagal Login Email atau password anda salah ..!',
          '$errorMessage',
          snackPosition: SnackPosition.TOP, // Menampilkan Snackbar dari atas
          duration: Duration(seconds: 2),
        );
        throw Exception('$errorMessage');
      } else if (errorMessage == "Password salah") {
        Get.snackbar(
          'Gagal Login password salah',
          '$errorMessage',
          snackPosition: SnackPosition.TOP, // Menampilkan Snackbar dari atas
          duration: Duration(seconds: 2),
        );
        throw Exception('$errorMessage');
      } else {
        Get.snackbar(
          'Gagal Login !..',
          '$errorMessage',
          snackPosition: SnackPosition.TOP, // Menampilkan Snackbar dari atas
          duration: Duration(seconds: 2),
        );
        throw Exception('$errorMessage');
      }
    }
  }

  Future<void> saveTokenToSharedPreferencess(
      String idWaiter, String name, String email) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('id_waiter', idWaiter);
    await prefs.setString('username', name);
    await prefs.setString('email', email);
  }
}
