import 'package:dikasir/app/modules/detail/views/detail_view.dart';
import 'package:dikasir/app/modules/home/controllers/home_controller.dart';
import 'package:dikasir/app/modules/home/views/home_view.dart';
import 'package:dikasir/app/modules/login/views/login_view.dart';
import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';

import 'package:get/get.dart';

import '../../customerOrders/views/customer_orders_view.dart';
import '../../utils/sidebar.dart';
import '../controllers/navigation_controller.dart';

class NavigationView extends GetView<NavigationController> {
  final NavigationController navigationController =
      Get.put(NavigationController());
  final HomeController homeController = Get.put(HomeController());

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
                return HomeView();
              case 1:
                return CustomerOrdersView();
              default:
                return Container();
            }
          }),
          SideBar(),
        ],
      ),
    );
  }
}
