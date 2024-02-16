import 'package:get/get.dart';
import 'package:shared_preferences/shared_preferences.dart';

class SplashController extends GetxController {
  //TODO: Implement SplashController

  final count = 0.obs;
  @override
  Future<void> onInit() async {
    super.onInit();
  }

  @override
  Future<void> onReady() async {
    print('onr0');
    super.onReady();
    SharedPreferences prefs = await SharedPreferences.getInstance();
    String? token = prefs.getString('token');
    String? role = prefs.getString('role');

    // Jika kedua token bernilai null, pergi ke halaman login
    if (token != null && role != null) {
      print("aaa");
      print(role);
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
      print("anu");
      Future.delayed(Duration(seconds: 2), () {
        Get.offAllNamed('/login');
      });
    }
  }

  @override
  void onClose() {}
  void increment() => count.value++;
}
