import 'package:dikasir/app/modules/konfimasiPesanan/views/konfimasi_pesanan_view.dart';
import 'package:dikasir/app/modules/utils/sidebarChef.dart';
import 'package:flutter/material.dart';

import 'package:get/get.dart';

import '../controllers/navigation_chef_controller.dart';

class NavigationChefView extends GetView<NavigationChefController> {
  final NavigationChefController navigationController =
      Get.put(NavigationChefController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Stack(
        children: <Widget>[
          Obx(() {
            final navigationState = navigationController.navigationState.value;
            // Gantilah bagian ini sesuai dengan logic navigasi Anda
            switch (navigationState) {
              case 0:
                return KonfimasiPesananView();
              default:
                return Container();
            }
          }),
          SideBarChef(),
        ],
      ),
    );
  }
}
