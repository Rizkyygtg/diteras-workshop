// ignore_for_file: prefer_const_literals_to_create_immutables, prefer_const_constructors

import 'package:dikasir/app/data/models/search_model.dart';
import 'package:dikasir/app/modules/detail/views/detail_view.dart';
import 'package:dikasir/app/modules/home/controllers/home_controller.dart';
import 'package:dikasir/app/modules/home/controllers/semua_controller.dart';
import 'package:dikasir/app/modules/home/views/home_view.dart';
import 'package:dikasir/app/modules/utils/formatDate.dart';
import 'package:dikasir/app/modules/utils/semua.dart';
import 'package:flutter/material.dart';

import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:lottie/lottie.dart';
import 'package:shimmer/shimmer.dart';

import '../../navigation/controllers/navigation_controller.dart';
import '../../navigation/views/navigation_view.dart';
import '../controllers/customer_orders_controller.dart';

class CustomerOrdersView extends GetView<CustomerOrdersController> {
  CustomerOrdersController controller = Get.put(CustomerOrdersController());
  SemuaController semuaController = Get.find<SemuaController>();
  HomeController homeController = Get.find<HomeController>();
  final NavigationController navigationController =
      Get.find<NavigationController>();

  CustomerOrdersView({super.key});
  @override
  Widget build(BuildContext context) {
    double textScaleFactor = MediaQuery.of(context).textScaleFactor;
    final app = AppBar(
      elevation: 0, // Menghilangkan shadow di bawah AppBar
      backgroundColor:
          const Color.fromARGB(255, 244, 244, 244), // Membuat AppBar transparan
      toolbarHeight: 0,
    );
    final mediaHeight = MediaQuery.of(context).size.height;
    final mediaWidth = MediaQuery.of(context).size.width;
    final mediaBody = mediaHeight -
        app.preferredSize.height -
        MediaQuery.of(context).padding.top;
    final query = MediaQuery.of(context);

    return MediaQuery(
      data: query.copyWith(
          textScaleFactor: query.textScaleFactor.clamp(1.0, 1.15)),
      child: Scaffold(
        backgroundColor: Color.fromARGB(255, 244, 244, 244),
        appBar: app,
        body: Column(
          children: [
            Expanded(
              flex: 1,
              child: Padding(
                padding: const EdgeInsets.only(left: 30),
                child: Container(
                  height: mediaHeight,
                  width: mediaWidth,
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Align(
                        alignment: Alignment.centerLeft,
                        child: Text(
                          "Cutomer Orders",
                          style: GoogleFonts.poppins(
                            textStyle: TextStyle(
                              fontSize: 20,
                              color: Colors.black,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ),
                      ),
                      Align(
                        alignment: Alignment.centerLeft,
                        child: Text(
                            "Selesaikan pesanan dibawah untuk melanjutkan pembayaran"),
                      )
                    ],
                  ),
                ),
              ),
            ),
            Expanded(
              flex: 6,
              child: Container(
                child: Obx(() {
                  if (controller.isLoading.value) {
                    return Shimmer.fromColors(
                      baseColor: Colors.grey[300]!, // Warna base untuk Shimmer
                      highlightColor: Colors.grey[100]!,
                      child: Padding(
                        padding: const EdgeInsets.all(10),
                        child: Container(
                          height: mediaHeight,
                          child: ListView.builder(
                              physics: NeverScrollableScrollPhysics(),
                              shrinkWrap: true,
                              itemCount: 5,
                              itemBuilder: (BuildContext context, index) {
                                return Padding(
                                  padding: const EdgeInsets.all(8.0),
                                  child: Container(
                                    height: mediaHeight * 0.25,
                                    decoration: const BoxDecoration(
                                      color: Colors.orange,
                                      borderRadius: BorderRadius.all(
                                        Radius.circular(
                                          20,
                                        ),
                                      ),
                                    ),
                                  ),
                                );
                              }),
                        ),
                      ),
                    );
                  } else if (controller.pesananCustomer.data?.isEmpty ?? true) {
                    return Container(
                      height: mediaHeight * 0.25,
                      child: Center(
                        child:
                            Lottie.asset('assets/notList.json', repeat: true),
                      ),
                    );
                  } else {
                    return Padding(
                      padding: const EdgeInsets.fromLTRB(30, 10, 30, 30),
                      child: Container(
                        height: mediaBody,
                        width: mediaWidth,
                        decoration: BoxDecoration(
                          color: Color(0xFFF9F9F9),
                          borderRadius: BorderRadius.circular(15),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.grey.withOpacity(0.5),
                              spreadRadius: 2,
                              blurRadius: 5,
                              offset: Offset(
                                  2, 3), // changes the position of shadow
                            ),
                          ],
                        ),
                        child: Padding(
                          padding: const EdgeInsets.all(20.0),
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.start,
                            children: [
                              Row(
                                mainAxisAlignment:
                                    MainAxisAlignment.spaceAround,
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    "No transaksi",
                                    style: GoogleFonts.poppins(
                                      textStyle: TextStyle(
                                        fontSize: 17,
                                        color: Colors.black,
                                        fontWeight: FontWeight.w500,
                                      ),
                                    ),
                                  ),
                                  Text(
                                    "Tanggal",
                                    style: GoogleFonts.poppins(
                                      textStyle: TextStyle(
                                        fontSize: 17,
                                        color: Colors.black,
                                        fontWeight: FontWeight.w500,
                                      ),
                                    ),
                                  ),
                                  Text(
                                    "Bayar",
                                    style: GoogleFonts.poppins(
                                      textStyle: TextStyle(
                                        fontSize: 17,
                                        color: Colors.black,
                                        fontWeight: FontWeight.w500,
                                      ),
                                    ),
                                  ),
                                  Text(
                                    "Total",
                                    style: GoogleFonts.poppins(
                                      textStyle: TextStyle(
                                        fontSize: 17,
                                        color: Colors.black,
                                        fontWeight: FontWeight.w500,
                                      ),
                                    ),
                                  ),
                                  Text(
                                    "Kembalian",
                                    style: GoogleFonts.poppins(
                                      textStyle: TextStyle(
                                        fontSize: 17,
                                        color: Colors.black,
                                        fontWeight: FontWeight.w500,
                                      ),
                                    ),
                                  ),
                                  Padding(
                                    padding: const EdgeInsets.only(right: 30),
                                    child: Text(
                                      "Aksi",
                                      style: GoogleFonts.poppins(
                                        textStyle: TextStyle(
                                          fontSize: 17,
                                          color: Colors.black,
                                          fontWeight: FontWeight.w500,
                                        ),
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                              SizedBox(
                                height: 15,
                              ),
                              Divider(
                                height: 2,
                                color: Color.fromARGB(255, 221, 221, 221),
                                thickness: 1.6,
                                indent: 23, //spacing at the start of divider
                                endIndent: 23,
                              ),
                              SizedBox(
                                height: 10,
                              ),
                              ListView.builder(
                                itemCount:
                                    controller.pesananCustomer.data!.length,
                                physics: NeverScrollableScrollPhysics(),
                                shrinkWrap: true,
                                itemBuilder: (BuildContext context, int index) {
                                  final orderData =
                                      controller.pesananCustomer.data![index];
                                  final totalHarga =
                                      orderData.transaksi!.totalPrice ?? 0;
                                  final totalBayar =
                                      orderData.transaksi!.totalPay ?? 0;
                                  final totalKembalian =
                                      orderData.transaksi!.totalReturn ?? 0;
                                  return Card(
                                    color: Colors.transparent,
                                    elevation: 0,
                                    shape: RoundedRectangleBorder(
                                      borderRadius: BorderRadius.circular(
                                          10.0), // Sesuaikan dengan radius yang diinginkan
                                    ),
                                    child: Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceAround,
                                        children: [
                                          Container(
                                            width: mediaWidth / 7,
                                            child: Text(
                                              "#${orderData.transaksi!.id.toString()}",
                                              overflow: TextOverflow.ellipsis,
                                              maxLines: 1,
                                              style: GoogleFonts.poppins(
                                                  textStyle: TextStyle(
                                                      fontSize: 14,
                                                      color: Colors.black,
                                                      fontWeight:
                                                          FontWeight.w300)),
                                            ),
                                          ),
                                          Text(
                                            orderData.transaksi!.createdAt
                                                .toString(),
                                            style: GoogleFonts.poppins(
                                                textStyle: TextStyle(
                                                    fontSize: 12,
                                                    fontWeight:
                                                        FontWeight.w300)),
                                          ),
                                          Text(
                                            totalHarga.toRupiah(),
                                            style: GoogleFonts.poppins(
                                                textStyle: TextStyle(
                                                    fontSize: 12,
                                                    fontWeight:
                                                        FontWeight.w300)),
                                          ),
                                          Padding(
                                            padding:
                                                const EdgeInsets.only(left: 40),
                                            child: Text(
                                              totalBayar.toRupiah(),
                                              style: GoogleFonts.poppins(
                                                  textStyle: TextStyle(
                                                      fontSize: 12,
                                                      fontWeight:
                                                          FontWeight.w300)),
                                            ),
                                          ),
                                          Padding(
                                            padding:
                                                const EdgeInsets.only(left: 50),
                                            child: Text(
                                              totalKembalian.toRupiah(),
                                              style: GoogleFonts.poppins(
                                                  textStyle: TextStyle(
                                                      fontSize: 12,
                                                      fontWeight:
                                                          FontWeight.w300)),
                                            ),
                                          ),
                                          ElevatedButton.icon(
                                            icon: Icon(
                                              Icons.list_alt_outlined,
                                              size: textScaleFactor <= 1.15
                                                  ? 18
                                                  : 18,
                                              color: Colors.black,
                                            ),
                                            label: Text(
                                              "Detail",
                                              style: TextStyle(
                                                  fontSize:
                                                      textScaleFactor <= 1.15
                                                          ? 10
                                                          : 9,
                                                  fontWeight: FontWeight.w500,
                                                  color: Colors.black),
                                            ),
                                            style: ElevatedButton.styleFrom(
                                              backgroundColor:
                                                  Color(0xFFF9F9F9),
                                              shape: ContinuousRectangleBorder(
                                                borderRadius:
                                                    BorderRadius.circular(20.0),
                                              ),
                                            ),
                                            onPressed: () {
                                              Get.to(() => NavigationView(),
                                                  arguments:
                                                      orderData.transaksi?.id);
                                              navigationController
                                                  .navigationState.value = 0;
                                              homeController
                                                  .extractDetailTransaksi(
                                                      orderData);
                                            },
                                          ),
                                        ]),
                                  );
                                },
                              ),
                            ],
                          ),
                        ),
                      ),
                    );
                  }
                }),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
