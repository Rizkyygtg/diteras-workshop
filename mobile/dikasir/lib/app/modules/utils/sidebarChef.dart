// ignore_for_file: prefer_const_constructors, sort_child_properties_last

import 'package:dikasir/app/modules/home/controllers/home_controller.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';

import '../../data/models/pesanan_model.dart';
import '../customerOrders/controllers/customer_orders_controller.dart';
import '../navigation/controllers/navigation_controller.dart';
import '../navigationChef/controllers/navigation_chef_controller.dart';

class SideBarChefController extends GetxController {
  var isSidebarOpened = false.obs;

  void toggleSidebar() {
    isSidebarOpened.toggle();
  }
}

class SideBarChef extends StatelessWidget {
  final SideBarChefController sideBarChefController =
      Get.put(SideBarChefController());
  final NavigationChefController navigationChefController =
      Get.put(NavigationChefController());
  final HomeController homeController = Get.put(HomeController());
  final CustomerOrdersController customerOrdersController =
      Get.put(CustomerOrdersController());

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width / 2.4;

    return Obx(() {
      return AnimatedPositioned(
        duration: const Duration(milliseconds: 300),
        top: 0,
        bottom: 0,
        left: sideBarChefController.isSidebarOpened.value ? 0 : -screenWidth,
        right:
            sideBarChefController.isSidebarOpened.value ? 0 : screenWidth - 10,
        child: Row(
          children: <Widget>[
            Expanded(
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 20),
                color: Color(0xFFF488D7A),
                child: Column(
                  children: <Widget>[
                    SizedBox(
                      height: 100,
                    ),
                    ListTile(
                      title: Text(
                        "Dikasiri",
                        style: TextStyle(
                            color: Colors.white,
                            fontSize: 30,
                            fontWeight: FontWeight.w800),
                      ),
                      subtitle: Text(
                        "Dikasiri.com",
                        style: TextStyle(
                          color: Color(0xFFFDFF2EC),
                          fontSize: 18,
                        ),
                      ),
                      leading: CircleAvatar(
                        backgroundColor: Color(0xFFFDFF2EC),
                        child: Icon(
                          Icons.perm_identity,
                          color: Color(0xFFF488D7A),
                        ),
                        radius: 40,
                      ),
                    ),
                    Divider(
                      height: 64,
                      thickness: 0.5,
                      color: Colors.white.withOpacity(0.3),
                      indent: 32,
                      endIndent: 32,
                    ),
                    MenuItem(
                      icon: Icons.home,
                      title: "Transaction",
                      onTap: () {
                        navigationChefController.navigationState.value = 0;
                        sideBarChefController.isSidebarOpened.value = false;
                        homeController.transaksiResponse.value =
                            TransaksiResponse();
                        homeController.detailTransaction.clear();
                        // homeController.cartList.clear();
                        // homeController.namaCustomerController.clear();
                        // homeController.id.value = "";
                      },
                    ),
                    // MenuItem(
                    //   icon: Icons.shopping_basket,
                    //   title: "My Orders",
                    //   onTap: () {
                    //     navigationChefController.navigationState.value = 1;
                    //     sideBarChefController.isSidebarOpened.value = false;
                    //     homeController.transaksiResponse.value =
                    //         TransaksiResponse();
                    //     homeController.detailTransaction.clear();
                    //     customerOrdersController.refreshData();
                    //   },
                    // ),
                    Divider(
                      height: 64,
                      thickness: 0.5,
                      color: Colors.white.withOpacity(0.3),
                      indent: 32,
                      endIndent: 32,
                    ),
                    MenuItem(
                      icon: Icons.exit_to_app,
                      title: "Logout",
                      onTap: () {
                        showDialog(
                          context: context,
                          builder: (context) {
                            return AlertDialog(
                              content: Column(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  // Lottie.asset(
                                  //   "assets/Animation_logout.json", // Ganti dengan nama file Lottie Anda
                                  //   width: 100.0,
                                  //   height: 100.0,
                                  //   fit: BoxFit.cover,
                                  // ),
                                  SizedBox(height: 20),
                                  Center(
                                    child: Text(
                                      "Anda Akan Logout ?",
                                      style: TextStyle(
                                        color: Color(0xff3CA2D9),
                                        fontWeight: FontWeight.w700,
                                        fontSize: 18.0,
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                              actions: <Widget>[
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    ElevatedButton(
                                      child: Text('Ya',
                                          style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                            fontSize: 14,
                                            color: Colors.white,
                                            fontWeight: FontWeight.bold,
                                          ))),
                                      onPressed: () {
                                        homeController.logout();
                                      },
                                      style: ElevatedButton.styleFrom(
                                        shape: RoundedRectangleBorder(
                                          borderRadius:
                                              BorderRadius.circular(10.0),
                                        ),
                                        backgroundColor: Colors.green,
                                      ),
                                    ),
                                    SizedBox(width: 8),
                                    ElevatedButton(
                                      child: Text('Tidak',
                                          style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                            fontSize: 14,
                                            color: Colors.white,
                                            fontWeight: FontWeight.bold,
                                          ))),
                                      onPressed: () {
                                        Get.back();
                                      },
                                      style: ElevatedButton.styleFrom(
                                        shape: RoundedRectangleBorder(
                                          borderRadius:
                                              BorderRadius.circular(10.0),
                                        ),
                                        backgroundColor: Colors.red,
                                      ),
                                    ),
                                  ],
                                ),
                              ],
                            );
                          },
                        );
                      },
                    ),
                  ],
                ),
              ),
            ),
            Align(
              alignment: Alignment(0, -0.7),
              child: GestureDetector(
                onTap: () {
                  sideBarChefController.toggleSidebar();
                },
                child: ClipPath(
                  clipper: CustomMenuClipper(),
                  child: Container(
                    width: MediaQuery.of(context).size.width / 1.7,
                    height: 110,
                    color: Color(0xFFF488D7A),
                    alignment: Alignment.centerLeft,
                    child: Obx(() {
                      return AnimatedCrossFade(
                        duration: const Duration(milliseconds: 300),
                        crossFadeState:
                            sideBarChefController.isSidebarOpened.value
                                ? CrossFadeState.showSecond
                                : CrossFadeState.showFirst,
                        firstChild: Icon(
                          Icons.menu,
                          color: Color(0xFFFDFF2EC),
                          size: 25,
                        ),
                        secondChild: Icon(
                          Icons.close,
                          color: Color(0xFFFDFF2EC),
                          size: 25,
                        ),
                      );
                    }),
                  ),
                ),
              ),
            ),
          ],
        ),
      );
    });
  }
}

class CustomMenuClipper extends CustomClipper<Path> {
  @override
  Path getClip(Size size) {
    Paint paint = Paint();
    paint.color = Colors.white;

    final width = size.width;
    final height = size.height;

    Path path = Path();
    path.moveTo(0, 0);
    path.quadraticBezierTo(0, 10, 11, 20);
    path.quadraticBezierTo(
        width - 562, height / 2 - 20, width - 562, height / 2);
    path.quadraticBezierTo(width - 562, height / 2 + 20, 11, height - 20);
    path.quadraticBezierTo(0, height - 10, 0, height);
    path.close();
    return path;
  }

  @override
  bool shouldReclip(CustomClipper<Path> oldClipper) {
    return true;
  }
}

class MenuItem extends StatelessWidget {
  final IconData icon;
  final String title;
  final Function()? onTap;

  const MenuItem(
      {Key? key, required this.icon, required this.title, this.onTap})
      : super(key: key);

  @override
  Widget build(BuildContext context) {
    double textScaleFactor = MediaQuery.of(context).textScaleFactor;
    return GestureDetector(
      onTap: onTap,
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Row(
          children: <Widget>[
            Icon(
              icon,
              color: Color(0xFFFDFF2EC),
              size: 25,
            ),
            SizedBox(
              width: 20,
            ),
            Text(
              title,
              style: TextStyle(
                  fontWeight: FontWeight.w300,
                  fontSize: textScaleFactor <= 1.15 ? 17 : 12,
                  color: Colors.white),
            )
          ],
        ),
      ),
    );
  }
}
