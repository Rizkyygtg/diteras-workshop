import 'package:flutter_easyloading/flutter_easyloading.dart';
import 'package:get/get.dart';

class NavigationController extends GetxController {
  //TODO: Implement NavigationController

  final count = 0.obs;
  var navigationState = 0.obs;
  @override
  void onInit() {
    super.onInit();
    EasyLoading.dismiss();
  }

  @override
  void onReady() {
    super.onReady();
  }

  @override
  void onClose() {}
  void increment() => count.value++;
}
