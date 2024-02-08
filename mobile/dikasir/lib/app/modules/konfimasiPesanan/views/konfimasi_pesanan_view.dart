import 'package:dikasir/app/modules/utils/waitingCook.dart';
import 'package:flutter/material.dart';

import 'package:get/get.dart';
import 'package:badges/badges.dart' as badges;
import 'package:google_fonts/google_fonts.dart';
import '../controllers/konfimasi_pesanan_controller.dart';

class KonfimasiPesananView extends GetView<KonfimasiPesananController> {
  KonfimasiPesananController konfimasiPesananController =
      Get.put(KonfimasiPesananController());

  @override
  Widget build(BuildContext context) {
    double textScaleFactor = MediaQuery.of(context).textScaleFactor;

    final mediaHeight = MediaQuery.of(context).size.height;
    final myAppbar = AppBar(
      backgroundColor: Colors.white,
      elevation: 0,
      actions: [],
      title: Padding(
        padding: const EdgeInsets.all(10.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              "Orders",
              style: GoogleFonts.poppins(
                  textStyle: TextStyle(
                      fontSize: 20,
                      color: Colors.black,
                      fontWeight: FontWeight.w600)),
            ),
            Text(
              "Konfirmasi pesanan yang tertera di bawah",
              style: GoogleFonts.poppins(
                  textStyle: TextStyle(
                      fontSize: 13,
                      color: Colors.black,
                      fontWeight: FontWeight.w300)),
            ),
          ],
        ),
      ),
      bottom: TabBar(
          indicatorColor: Colors.blue,
          dividerColor: Colors.white,
          labelColor: Colors.blue,
          unselectedLabelColor: Colors.black,
          controller: konfimasiPesananController.tabController,
          tabs: [
            Tab(child: Obx(() {
              return badges.Badge(
                showBadge:
                    (konfimasiPesananController.orderProses.isNotEmpty ?? true),
                badgeAnimation: badges.BadgeAnimation.slide(),
                badgeContent: Text(
                  (konfimasiPesananController.orderProses.length ?? 0)
                      .toString(),
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 10,
                  ),
                ),
                position: badges.BadgePosition.topEnd(top: -10, end: -15),
                badgeStyle: badges.BadgeStyle(
                  shape: badges.BadgeShape.circle,
                  badgeColor: Colors.orange,
                ),
                child: Text(
                  "Diproses",
                  style: TextStyle(
                    fontSize: 14,
                  ),
                ),
              );
            })),
            Tab(child: Obx(() {
              return badges.Badge(
                showBadge:
                    (konfimasiPesananController.orderDikirim.isNotEmpty ??
                        true),
                badgeAnimation: badges.BadgeAnimation.slide(),
                badgeContent: Text(
                  (konfimasiPesananController.orderDikirim.length ?? 0)
                      .toString(),
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 10,
                  ),
                ),
                position: badges.BadgePosition.topEnd(top: -10, end: -15),
                badgeStyle: badges.BadgeStyle(
                  shape: badges.BadgeShape.circle,
                  badgeColor: Colors.orange,
                ),
                child: Text(
                  "Dikirim",
                  style: TextStyle(
                    fontSize: 14,
                  ),
                ),
              );
            })),
            Tab(child: Obx(() {
              return badges.Badge(
                showBadge:
                    (konfimasiPesananController.orderDiterima.isNotEmpty ??
                        true),
                badgeAnimation: badges.BadgeAnimation.slide(),
                badgeContent: Text(
                  (konfimasiPesananController.orderDiterima.length ?? 0)
                      .toString(),
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 10,
                  ),
                ),
                position: badges.BadgePosition.topEnd(top: -10, end: -15),
                badgeStyle: badges.BadgeStyle(
                  shape: badges.BadgeShape.circle,
                  badgeColor: Colors.orange,
                ),
                child: Text(
                  "Belum bayar",
                  style: TextStyle(
                    fontSize: 14,
                  ),
                ),
              );
            })),
          ],
          labelStyle: GoogleFonts.poppins(
            textStyle: TextStyle(
              fontSize: 14,
              color: Colors.blue,
              fontWeight: FontWeight.bold, // Font Weight untuk yang terpilih
            ),
          ),
          unselectedLabelStyle: GoogleFonts.poppins(
            textStyle: TextStyle(
              fontSize: 14,
              fontWeight:
                  FontWeight.normal, // Font Weight untuk yang tidak terpilih
            ),
          )),
    );
    final query = MediaQuery.of(context);

    return MediaQuery(
      data: query.copyWith(
          textScaleFactor: query.textScaleFactor.clamp(1.0, 1.15)),
      child: DefaultTabController(
        length: 3,
        child: Scaffold(
            appBar: myAppbar,
            body: Container(
              decoration: BoxDecoration(
                color: const Color.fromARGB(255, 237, 237, 237),
              ),
              child: TabBarView(
                  controller: konfimasiPesananController.tabController,
                  children: [WaitingCook(), WaitingCook(), WaitingCook()]),
            )),
      ),
    );
  }
}
