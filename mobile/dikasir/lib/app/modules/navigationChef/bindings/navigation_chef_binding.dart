import 'package:get/get.dart';

import '../controllers/navigation_chef_controller.dart';

class NavigationChefBinding extends Bindings {
  @override
  void dependencies() {
    Get.lazyPut<NavigationChefController>(
      () => NavigationChefController(),
    );
  }
}
