// ignore_for_file: must_be_immutable, prefer_const_constructors

import 'package:carbon_icons/carbon_icons.dart';
import 'package:dikasir/app/data/models/pesanan_model.dart';
import 'package:dikasir/app/modules/customerOrders/controllers/customer_orders_controller.dart';
import 'package:dikasir/app/modules/utils/formatDate.dart';
import 'package:flutter/material.dart';
import 'package:flutter_easyloading/flutter_easyloading.dart';

import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../data/models/search_model.dart';
import '../../../data/providers/services.dart';
import '../../home/controllers/home_controller.dart';
import '../../navigation/views/navigation_view.dart';
import '../controllers/detail_controller.dart';

class DetailView extends GetView<DetailController> {
  DetailView({Key? key}) : super(key: key);
  @override
  Widget build(BuildContext context) {
    // final orderId = Get.arguments as String?;
    // final orderData =
    //     Get.put(CustomerOrdersController()).findOrderById(orderId ?? '');

    // final CustomerOrdersController customerOrdersController =
    //     Get.find<CustomerOrdersController>();
    final HomeController homeController = Get.find<HomeController>();

    // print(orderData?.transaksi.toString());

    // if (orderData == null) {
    //   return const Scaffold(
    //     body: Center(
    //       child: Text('Pesanan tidak ditemukan'),
    //     ),
    //   );
    // }

    // final transaksi = orderData.transaksi;
    // final totalBayar = transaksi!.totalHarga ?? 0;
    // final detailTransaksiList = transaksi.detailTransaksi ?? [];

    double textScaleFactor = MediaQuery.of(context).textScaleFactor;
    final app = AppBar(
      elevation: 0, // Menghilangkan shadow di bawah AppBar
      backgroundColor: Colors.white, // Membuat AppBar transparan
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
        backgroundColor: Color(0xFFFFFFFF),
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
                          "Order Details",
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
              flex: 5,
              child: Container(
                height: mediaBody / 1,
                width: mediaWidth,
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Expanded(
                      flex: 4,
                      child: Padding(
                        padding: const EdgeInsets.all(12.0),
                        child: Align(
                          alignment: Alignment.topCenter,
                          child: ListView.builder(
                            itemCount: homeController.detailTransaction.length,
                            shrinkWrap: true,
                            physics: ScrollPhysics(),
                            itemBuilder: (BuildContext context, int index) {
                              final menuData =
                                  homeController.detailTransaction[index];
                              final hargaSub = menuData.subTotal ?? 0;
                              final harga = menuData.price ?? 0;

                              return Padding(
                                padding:
                                    const EdgeInsets.fromLTRB(13, 10, 13, 0),
                                child: Card(
                                  color: Colors.transparent,
                                  elevation: 0,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(
                                        10.0), // Sesuaikan dengan radius yang diinginkan
                                  ),
                                  child: Container(
                                    decoration: BoxDecoration(
                                      border: Border.all(
                                        color: const Color.fromARGB(255, 211,
                                            211, 211), // Warna garis tepi
                                        width: 1.0, // Lebar garis tepi
                                      ),
                                      borderRadius: BorderRadius.circular(10.0),
                                    ),
                                    padding: const EdgeInsets.fromLTRB(
                                        20, 18, 20, 10),
                                    child: Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.start,
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Container(
                                          height: 80,
                                          width: 80,
                                          alignment: Alignment.topLeft,
                                          decoration: BoxDecoration(
                                              image: DecorationImage(
                                                image: AssetImage(
                                                    'assets/TefaBakery.jpg'),
                                                // image: NetworkImage(Api.gambar +
                                                //     menuData.foto.toString()),
                                                fit: BoxFit.cover,
                                              ),
                                              borderRadius:
                                                  BorderRadius.circular(10)),
                                        ),
                                        SizedBox(
                                          width: 10,
                                        ),
                                        Expanded(
                                          child: Column(
                                            mainAxisAlignment:
                                                MainAxisAlignment.start,
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Container(
                                                    width:
                                                        MediaQuery.of(context)
                                                                .size
                                                                .width *
                                                            0.20,
                                                    child: Text(
                                                      maxLines: 1,
                                                      overflow:
                                                          TextOverflow.ellipsis,
                                                      menuData.name ?? '',
                                                      style: TextStyle(
                                                          fontSize:
                                                              textScaleFactor <=
                                                                      1.15
                                                                  ? 15
                                                                  : 12,
                                                          color: Colors.black,
                                                          fontWeight:
                                                              FontWeight.bold),
                                                    ),
                                                  ),
                                                ],
                                              ),
                                              Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(harga.toRupiah(),
                                                      style:
                                                          GoogleFonts.poppins(
                                                        fontSize:
                                                            textScaleFactor <=
                                                                    1.15
                                                                ? 15
                                                                : 12,
                                                        color: Colors.black,
                                                      )),
                                                  Row(
                                                    children: [
                                                      Text("*",
                                                          style: GoogleFonts
                                                              .poppins(
                                                            fontSize:
                                                                textScaleFactor <=
                                                                        1.15
                                                                    ? 15
                                                                    : 12,
                                                            color: Colors.black,
                                                          )),
                                                      Text(
                                                          menuData.qty
                                                              .toString(), // Tampilkan kuantitas dari map
                                                          style: GoogleFonts
                                                              .poppins(
                                                            fontSize:
                                                                textScaleFactor <=
                                                                        1.15
                                                                    ? 15
                                                                    : 12,
                                                          )),
                                                    ],
                                                  ),
                                                ],
                                              ),
                                              SizedBox(
                                                height: 10,
                                              ),
                                              Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                      'Total Barang : ', // Tampilkan kuantitas dari map

                                                      style:
                                                          GoogleFonts.poppins(
                                                        fontSize:
                                                            textScaleFactor <=
                                                                    1.15
                                                                ? 15
                                                                : 12,
                                                      )),
                                                  Text(
                                                    hargaSub.toRupiah(),
                                                    style: TextStyle(
                                                        fontSize:
                                                            textScaleFactor <=
                                                                    1.15
                                                                ? 15
                                                                : 12,
                                                        fontWeight:
                                                            FontWeight.w700),
                                                  )
                                                ],
                                              ),
                                            ],
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              );
                            },
                          ),
                        ),
                      ),
                    ),

                    // height: 100.0,
                    // decoration: const BoxDecoration(
                    //   color: Colors.orange,
                    // ),
                    Obx(
                      () => Expanded(
                        flex: 3,
                        child: Align(
                          alignment: Alignment.topCenter,
                          child: SingleChildScrollView(
                            child: Column(
                              children: [
                                IntrinsicHeight(
                                  child: Padding(
                                    padding: const EdgeInsets.only(
                                        top: 20, right: 20),
                                    child: Container(
                                      decoration: BoxDecoration(
                                          color: Color(0xFFFDFF2EC),
                                          borderRadius:
                                              BorderRadius.circular(8)),
                                      // color: Colors.blue,
                                      child: Padding(
                                        padding: const EdgeInsets.only(
                                            top: 20, bottom: 10),
                                        child: Column(
                                          children: [
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      25, 0, 25, 25),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    "Total",
                                                    style: GoogleFonts.poppins(
                                                      fontSize: 20,
                                                      fontWeight:
                                                          FontWeight.bold,
                                                    ),
                                                  ),
                                                  Text(
                                                    homeController.totalPrice
                                                        .toRupiah(),
                                                    style: GoogleFonts.poppins(
                                                      fontSize: 20,
                                                      fontWeight:
                                                          FontWeight.bold,
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      25, 0, 25, 10),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    "Customer",
                                                    style: GoogleFonts.poppins(
                                                      fontSize: 15,
                                                      fontWeight:
                                                          FontWeight.bold,
                                                    ),
                                                  ),
                                                  Obx(() => homeController
                                                              .namaCustomer
                                                              .value !=
                                                          ""
                                                      ? SizedBox(
                                                          height: 50,
                                                          width:
                                                              200, // Sesuaikan lebar berdasarkan desain Anda
                                                          child: TextField(
                                                            style: TextStyle(
                                                              fontSize:
                                                                  textScaleFactor <=
                                                                          1.15
                                                                      ? 14
                                                                      : 14,
                                                            ),
                                                            controller:
                                                                homeController
                                                                    .namaCustomerController,
                                                            enabled:
                                                                false, // Membuat TextField menjadi readonly
                                                            decoration:
                                                                InputDecoration(
                                                              filled: true,
                                                              fillColor:
                                                                  Colors.white,
                                                              border:
                                                                  OutlineInputBorder(
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            10.0),
                                                                borderSide: BorderSide(
                                                                    color: Colors
                                                                        .black),
                                                              ),
                                                              hintText:
                                                                  'Masukkan Nama',
                                                              suffixIcon: Icon(
                                                                CarbonIcons
                                                                    .user_avatar,
                                                              ),
                                                            ),
                                                          ),
                                                        )
                                                      : SizedBox(
                                                          height: 50,
                                                          width:
                                                              200, // Adjust the width based on your design
                                                          child: TextField(
                                                            style: TextStyle(
                                                              fontSize:
                                                                  textScaleFactor <=
                                                                          1.15
                                                                      ? 14
                                                                      : 14,
                                                            ),
                                                            controller:
                                                                homeController
                                                                    .namaCustomerController,
                                                            decoration:
                                                                InputDecoration(
                                                              filled: true,
                                                              fillColor:
                                                                  Colors.white,
                                                              border:
                                                                  OutlineInputBorder(
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            10.0),
                                                                borderSide: BorderSide(
                                                                    color: Colors
                                                                        .black),
                                                              ),
                                                              hintText:
                                                                  'Masukkan Nama',
                                                              suffixIcon: Icon(
                                                                CarbonIcons
                                                                    .user_avatar,
                                                              ),
                                                            ),
                                                          ),
                                                        ))
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      25, 0, 25, 25),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    "Nomor Meja",
                                                    style: GoogleFonts.poppins(
                                                      fontSize: 15,
                                                      fontWeight:
                                                          FontWeight.bold,
                                                    ),
                                                  ),
                                                  Obx(() => homeController
                                                              .namaCustomer
                                                              .value
                                                              .toString() !=
                                                          ""
                                                      ? SizedBox(
                                                          height: 60,
                                                          width: 100,
                                                          child:
                                                              DropdownButtonFormField<
                                                                  String>(
                                                            isExpanded: true,
                                                            value: homeController
                                                                    .selectedTable
                                                                    .value
                                                                    .isEmpty
                                                                ? null
                                                                : homeController
                                                                    .selectedTable
                                                                    .value,
                                                            decoration:
                                                                InputDecoration(
                                                              filled: true,
                                                              fillColor:
                                                                  Colors.white,
                                                              border:
                                                                  OutlineInputBorder(
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            10.0),
                                                                borderSide: BorderSide(
                                                                    color: Colors
                                                                        .black),
                                                              ),
                                                              suffixIcon: Icon(
                                                                  CarbonIcons
                                                                      .data_check),
                                                            ),
                                                            items:
                                                                homeController
                                                                    .tables
                                                                    .map((String
                                                                        value) {
                                                              return DropdownMenuItem<
                                                                  String>(
                                                                value: value,
                                                                child:
                                                                    Text(value),
                                                              );
                                                            }).toList(),
                                                            onChanged:
                                                                (newValue) {
                                                              homeController
                                                                      .selectedTable
                                                                      .value =
                                                                  newValue!;
                                                            },
                                                          ),
                                                        )
                                                      : SizedBox(
                                                          height: 60,
                                                          width: 100,
                                                          child:
                                                              DropdownButtonFormField<
                                                                  String>(
                                                            isExpanded: true,
                                                            value: homeController
                                                                    .selectedTable
                                                                    .value
                                                                    .isEmpty
                                                                ? null
                                                                : homeController
                                                                    .selectedTable
                                                                    .value,
                                                            decoration:
                                                                InputDecoration(
                                                              filled: true,
                                                              fillColor:
                                                                  Colors.white,
                                                              border:
                                                                  OutlineInputBorder(
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            10.0),
                                                                borderSide: BorderSide(
                                                                    color: Colors
                                                                        .black),
                                                              ),
                                                              suffixIcon: Icon(
                                                                  CarbonIcons
                                                                      .page_number),
                                                            ),
                                                            items:
                                                                homeController
                                                                    .tables
                                                                    .map((String
                                                                        value) {
                                                              return DropdownMenuItem<
                                                                  String>(
                                                                value: value,
                                                                child:
                                                                    Text(value),
                                                              );
                                                            }).toList(),
                                                            onChanged:
                                                                (newValue) {
                                                              homeController
                                                                      .selectedTable
                                                                      .value =
                                                                  newValue!;
                                                            },
                                                          ),
                                                        ))
                                                ],
                                              ),
                                            ),
                                            Divider(
                                              height: 2,
                                              color: Color.fromARGB(
                                                  255, 221, 221, 221),
                                              thickness: 2,
                                              indent:
                                                  23, //spacing at the start of divider
                                              endIndent: 23,
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      25, 25, 25, 0),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    "Items",
                                                    style: GoogleFonts.poppins(
                                                      fontSize: 14,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                    ),
                                                  ),
                                                  Text(
                                                    "${homeController.detailTransaction.length}",
                                                    style: GoogleFonts.poppins(
                                                      fontSize: 14,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      25, 10, 25, 0),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    "Shipping Cost",
                                                    style: GoogleFonts.poppins(
                                                      fontSize: 14,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                    ),
                                                  ),
                                                  Text(
                                                    "Free",
                                                    style: GoogleFonts.poppins(
                                                      fontSize: 14,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                  ),
                                ),
                                Column(
                                  children: [
                                    Padding(
                                      padding: const EdgeInsets.only(
                                          top: 20, right: 20),
                                      child: ElevatedButton(
                                        style: ElevatedButton.styleFrom(
                                          backgroundColor: Color(0xFFFDFF2EC),
                                          fixedSize: Size(
                                              MediaQuery.of(context)
                                                      .size
                                                      .width *
                                                  0.70,
                                              50), // Anda dapat menyesuaikan nilai ini untuk mendapatkan lebar yang diinginkan

                                          shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(12),
                                          ),
                                        ),
                                        onPressed: () async {
                                          homeController.getName();
                                          await EasyLoading.show(
                                            status: 'loading...',
                                            maskType: EasyLoadingMaskType.black,
                                          );
                                          if (homeController
                                              .detailTransaction.isNotEmpty) {
                                            if (homeController
                                                    .namaCustomer.value !=
                                                "") {
                                              homeController.submitOrder();
                                              Future.delayed(
                                                  Duration(seconds: 1), () {
                                                Get.off(NavigationView());
                                                homeController
                                                    .clearAllDetailTransactions();
                                              });
                                              EasyLoading.dismiss();
                                            } else {
                                              Get.snackbar(
                                                'Informasi',
                                                'Isikan Nama Customer', // Warna latar belakang
                                                colorText:
                                                    Colors.black, // Warna teks
                                                duration: Duration(
                                                    seconds:
                                                        5), // Durasi Snackbar
                                                snackPosition: SnackPosition
                                                    .TOP, // Posisi Snackbar
                                              );
                                              EasyLoading.dismiss();
                                            }
                                          }
                                        },
                                        child: Text(
                                          'Bayar ${homeController.totalPrice.toRupiah()}',
                                          style: GoogleFonts.poppins(
                                            textStyle: TextStyle(
                                              fontSize: 14,
                                              fontWeight: FontWeight.bold,
                                              color: Color(0xFFF488D7A),
                                            ),
                                          ),
                                        ),
                                      ),
                                    ),
                                    Padding(
                                      padding: const EdgeInsets.only(
                                          top: 15, right: 20),
                                      child: ElevatedButton(
                                        style: ElevatedButton.styleFrom(
                                          backgroundColor: Color(0xFFF488D7A),
                                          fixedSize: Size(
                                              MediaQuery.of(context)
                                                      .size
                                                      .width *
                                                  0.70,
                                              50), // Anda dapat menyesuaikan nilai ini untuk mendapatkan lebar yang diinginkan

                                          shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(12),
                                          ),
                                        ),
                                        onPressed: () {
                                          Get.back();
                                        },
                                        child: Text(
                                          'Kembali',
                                          style: GoogleFonts.poppins(
                                            textStyle: TextStyle(
                                              fontSize: 14,
                                              fontWeight: FontWeight.bold,
                                              color: Colors.white,
                                            ),
                                          ),
                                        ),
                                      ),
                                    ),
                                    Padding(
                                      padding: const EdgeInsets.only(
                                          right: 20, top: 11),
                                      child: Text(
                                        "Dengan mengklik tombol Bayar tersebut, semua pesanan akan masuk pada tampilan kasir untuk melanjutkan pembayaran",
                                        style: GoogleFonts.poppins(
                                          textStyle: TextStyle(
                                            fontSize: 11,
                                            fontWeight: FontWeight.w500,
                                            color: Color.fromARGB(
                                                255, 168, 168, 168),
                                          ),
                                        ),
                                      ),
                                    )
                                  ],
                                ),
                              ],
                            ),
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget buildQuantityButton(IconData icon, VoidCallback onPressed) {
    return Container(
      decoration: BoxDecoration(
        color: Color(0xFFD0E0FE),
        borderRadius: BorderRadius.circular(5),
      ),
      child: InkWell(
        onTap: onPressed,
        child: Icon(
          color: Colors.blue,
          icon,
          size: 20.0,
        ),
      ),
    );
  }
}
