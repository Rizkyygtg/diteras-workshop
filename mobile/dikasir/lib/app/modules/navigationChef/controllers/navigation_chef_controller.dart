import 'package:get/get.dart';

class NavigationChefController extends GetxController {
  //TODO: Implement NavigationChefController

  final count = 0.obs;
  var navigationState = 0.obs;
  @override
  void onInit() {
    super.onInit();
  }

  @override
  void onReady() {
    super.onReady();
  }

  @override
  void onClose() {}
  void increment() => count.value++;
}
