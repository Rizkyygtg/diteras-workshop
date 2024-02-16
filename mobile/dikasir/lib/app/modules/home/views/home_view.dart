// ignore_for_file: prefer_const_literals_to_create_immutables, prefer_const_constructors

import 'package:buttons_tabbar/buttons_tabbar.dart';
import 'package:carbon_icons/carbon_icons.dart';
import 'package:dikasir/app/modules/detail/views/detail_view.dart';
import 'package:dikasir/app/modules/utils/formatDate.dart';
import 'package:dikasir/app/modules/utils/makanan.dart';
import 'package:dikasir/app/modules/utils/minuman.dart';
import 'package:flutter/material.dart';

import 'package:get/get.dart';
import 'package:badges/badges.dart' as badges;
import 'package:google_fonts/google_fonts.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../../data/models/search_model.dart';
import '../../../data/providers/services.dart';
import '../../utils/semua.dart';
import '../controllers/home_controller.dart';

class HomeView extends GetView<HomeController> {
  HomeView({Key? key}) : super(key: key);
  final HomeController homeController = Get.find<HomeController>();
  @override
  Widget build(BuildContext context) {
    final mediaHeight = MediaQuery.of(context).size.height;
    final mediaWidth = MediaQuery.of(context).size.width;
    double textScaleFactor = MediaQuery.of(context).textScaleFactor;
    final app = AppBar(
      elevation: 0, // Menghilangkan shadow di bawah AppBar
      backgroundColor: Colors.white, // Membuat AppBar transparan
      toolbarHeight: 0,
    );
    final mediaBody = mediaHeight -
        app.preferredSize.height -
        MediaQuery.of(context).padding.top;
    final totalHarga = homeController.totalPrice;

    final query = MediaQuery.of(context);
    print('textscalefactor: ${query.textScaleFactor}');
    print('devicePixelRatio: ${query.devicePixelRatio}');
    return MediaQuery(
      data: query.copyWith(
          textScaleFactor: query.textScaleFactor.clamp(1.0, 1.15)),
      child: DefaultTabController(
        length: 4,
        child: Scaffold(
            appBar: app,
            body: Row(
              children: [
                Expanded(
                    flex: 7,
                    child: Column(
                      children: [
                        Expanded(
                          flex: 3,
                          child: Container(
                            color: Color(0xFFFDFF2EC),
                            child: Padding(
                              padding: const EdgeInsets.only(left: 40),
                              child: Row(
                                children: [
                                  Image.asset(
                                    "assets/Logo_dikasir_2.png",
                                    width: 85,
                                    height: 85,
                                    fit: BoxFit.fill,
                                  ),
                                  SizedBox(
                                    width: 10,
                                  ),
                                  Column(
                                    mainAxisAlignment: MainAxisAlignment.center,
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        "Dikasiri",
                                        style: GoogleFonts.poppins(
                                            textStyle: TextStyle(
                                                color: Color(0xFFF488D7A),
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 20
                                                        : 12,
                                                fontWeight: FontWeight.w400)),
                                      ),
                                      Text(
                                        "Sistem Informasi Kasir Tefa Bakery",
                                        style: GoogleFonts.poppins(
                                            textStyle: TextStyle(
                                                color: Color(0xFFF488D7A),
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 10
                                                        : 12,
                                                fontWeight: FontWeight.w500)),
                                      ),
                                      Container(
                                        width: 400,
                                        child: Text(
                                          "Jl. Mastrip, Krajan Timur, Sumbersari, Kec. Sumbersari, Kabupaten Jember, Jawa Timur 68121",
                                          style: GoogleFonts.poppins(
                                              color: Color(0xFFF488D7A),
                                              textStyle: TextStyle(
                                                  fontSize:
                                                      textScaleFactor <= 1.15
                                                          ? 9
                                                          : 12,
                                                  fontWeight: FontWeight.w500)),
                                        ),
                                      ),
                                    ],
                                  )
                                ],
                              ),
                            ),
                          ),
                        ),
                        Expanded(
                          flex: 2,
                          child: Container(
                            color: Color(0xFFFDFF2EC),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Padding(
                                  padding: const EdgeInsets.only(top: 7),
                                  child: Divider(
                                    height: 2,
                                    color: Color(0xFFF488D7A),
                                    thickness: 1,
                                    indent:
                                        50, //spacing at the start of divider
                                    endIndent: 50,
                                  ),
                                ),
                                Padding(
                                  padding:
                                      const EdgeInsets.only(left: 70, top: 10),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        "Menu",
                                        style: GoogleFonts.poppins(
                                            textStyle: TextStyle(
                                                color: Color(0xFFF488D7A),
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 16
                                                        : 12,
                                                fontWeight: FontWeight.w500)),
                                      ),
                                      Text(
                                        "Silahkan pilih kategori yang tersedia",
                                        style: GoogleFonts.poppins(
                                            textStyle: TextStyle(
                                                color: Color(0xFFF488D7A),
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 10
                                                        : 12,
                                                fontWeight: FontWeight.w400)),
                                      ),
                                    ],
                                  ),
                                )
                              ],
                            ),
                          ),
                        ),
                        Expanded(
                          flex: 10,
                          child: Container(
                            color: Color(0xFFFDFF2EC),
                            child: NestedScrollView(
                              headerSliverBuilder: (context, isScrolled) {
                                return <Widget>[
                                  SliverPersistentHeader(
                                    floating: true,
                                    pinned: true,
                                    delegate: MyTabBarDelegate(
                                      TabBar(
                                        indicatorPadding:
                                            EdgeInsets.fromLTRB(0, 5, 0, 5),
                                        controller: controller.tabController,
                                        labelColor: Colors.white,
                                        dividerColor: Colors.transparent,
                                        unselectedLabelColor:
                                            Color(0xFFF488D7A),
                                        isScrollable: true,
                                        labelStyle: GoogleFonts.poppins(
                                          textStyle: TextStyle(
                                            fontSize: textScaleFactor <= 1.15
                                                ? 12
                                                : 12,
                                            fontWeight: FontWeight.bold,
                                          ),
                                        ),
                                        unselectedLabelStyle:
                                            GoogleFonts.poppins(
                                          textStyle: TextStyle(
                                            fontSize: textScaleFactor <= 1.15
                                                ? 12
                                                : 12,
                                            fontWeight: FontWeight.normal,
                                          ),
                                        ),
                                        indicator: BoxDecoration(
                                          color: Color(0xFFF488D7A),
                                          borderRadius:
                                              BorderRadius.circular(10),
                                          boxShadow: [
                                            BoxShadow(
                                              color:
                                                  Colors.grey.withOpacity(0.5),
                                              spreadRadius: 2,
                                              blurRadius: 5,
                                              offset: Offset(2, 3),
                                            ),
                                          ],
                                        ),
                                        tabs: [
                                          Tab(
                                            child: Container(
                                              padding: EdgeInsets.symmetric(
                                                  horizontal: 20),
                                              child: Text("Semua",
                                                  style: GoogleFonts.poppins(
                                                      textStyle: TextStyle(
                                                          fontSize:
                                                              textScaleFactor <=
                                                                      1.15
                                                                  ? 12
                                                                  : 12,
                                                          fontWeight: FontWeight
                                                              .w500))),
                                            ),
                                          ),
                                          Tab(
                                            child: Container(
                                              padding: EdgeInsets.symmetric(
                                                  horizontal: 12),
                                              child: Text("Makanan",
                                                  style: GoogleFonts.poppins(
                                                      textStyle: TextStyle(
                                                          fontSize:
                                                              textScaleFactor <=
                                                                      1.15
                                                                  ? 12
                                                                  : 12,
                                                          fontWeight: FontWeight
                                                              .w500))),
                                            ),
                                          ),
                                          Tab(
                                            child: Container(
                                              padding: EdgeInsets.symmetric(
                                                  horizontal: 12),
                                              child: Text("Minuman",
                                                  style: GoogleFonts.poppins(
                                                      textStyle: TextStyle(
                                                          fontSize:
                                                              textScaleFactor <=
                                                                      1.15
                                                                  ? 12
                                                                  : 12,
                                                          fontWeight: FontWeight
                                                              .w500))),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                  ),
                                ];
                              },
                              body: TabBarView(
                                  controller: controller.tabController,
                                  children: [
                                    Semua(),
                                    Makanan(),
                                    Minuman(),
                                  ]),
                            ),
                          ),
                        ),
                      ],
                    )),
                Expanded(
                    flex: 4,
                    child: Container(
                      child: Column(
                        children: [
                          Expanded(
                              flex: 1,
                              child: Container(
                                child: Column(
                                  mainAxisAlignment:
                                      MainAxisAlignment.spaceEvenly,
                                  children: [
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      children: [
                                        Icon(
                                          CarbonIcons.user_avatar,
                                          color: Colors.black,
                                        ),
                                        SizedBox(
                                          width: 10,
                                        ),
                                        Obx(
                                          () => Text(
                                            homeController.namaWaiter
                                                .toString(),
                                            style: GoogleFonts.poppins(
                                                textStyle: TextStyle(
                                                    fontSize: 15,
                                                    fontWeight:
                                                        FontWeight.w400)),
                                          ),
                                        )
                                      ],
                                    ),
                                    Divider(
                                      height: 2,
                                      color: Colors.black38,
                                      thickness: 1,
                                      indent:
                                          23, //spacing at the start of divider
                                      endIndent: 23,
                                    ),
                                  ],
                                ),
                              )),
                          Expanded(
                              flex: 7,
                              child: Container(
                                child: Column(
                                  children: [
                                    Padding(
                                      padding: const EdgeInsets.only(
                                          left: 20, top: 5),
                                      child: Align(
                                        alignment: Alignment.topLeft,
                                        child: Text(
                                          "Pesanan",
                                          style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                  fontSize:
                                                      textScaleFactor <= 1.15
                                                          ? 17
                                                          : 12,
                                                  color: Colors.black,
                                                  fontWeight: FontWeight.w400)),
                                        ),
                                      ),
                                    ),
                                    SizedBox(
                                      height: 10,
                                    ),
                                    Padding(
                                        padding: const EdgeInsets.only(
                                            left: 15, right: 15),
                                        child: Obx(
                                          () => Container(
                                            decoration: BoxDecoration(
                                              color: Color(0xFFFDFF2EC),
                                              borderRadius:
                                                  BorderRadius.circular(10.0),
                                            ),
                                            height: mediaHeight / 2.2,
                                            width: mediaWidth,
                                            child: ListView.builder(
                                              itemCount: homeController
                                                      .detailTransaction
                                                      ?.length ??
                                                  0,
                                              shrinkWrap: true,
                                              physics: ScrollPhysics(),
                                              itemBuilder:
                                                  (BuildContext context,
                                                      int index) {
                                                final menuData = homeController
                                                    .detailTransaction![index];

                                                void addMenu() {
                                                  Map<String, dynamic> data = {
                                                    "id": menuData.menuId,
                                                    "name": menuData.name,
                                                    "category": "",
                                                    "price": menuData.price,
                                                    "picture": menuData.picture,
                                                  };
                                                  homeController
                                                      .addMenuToTransaction(
                                                          data);
                                                }

                                                void reduceMenu() {
                                                  Map<String, dynamic> data = {
                                                    "id": menuData.menuId,
                                                    "name": menuData.name,
                                                    "category": "",
                                                    "price": menuData.price,
                                                    "picture": menuData.picture,
                                                  };
                                                  homeController
                                                      .subtractQuantity(data);
                                                }

                                                final harga =
                                                    menuData.subTotal ?? 0;
                                                final menuId = menuData.menuId;
                                                print(menuId.toString() +
                                                    "akaka");
                                                final qty = homeController
                                                        .detailTransaction[
                                                            index]
                                                        .qty ??
                                                    0;
                                                final subTotal = homeController
                                                        .detailTransaction[
                                                            index]
                                                        .subTotal ??
                                                    0;

                                                return Padding(
                                                  padding:
                                                      const EdgeInsets.fromLTRB(
                                                          13, 0, 13, 0),
                                                  child: Card(
                                                    color: Colors.white,
                                                    elevation: 2,
                                                    shape:
                                                        RoundedRectangleBorder(
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                              10.0), // Sesuaikan dengan radius yang diinginkan
                                                    ),
                                                    child: Container(
                                                      color: Colors.transparent,
                                                      height:
                                                          mediaHeight * 0.15,
                                                      padding: const EdgeInsets
                                                          .fromLTRB(
                                                          10, 10, 10, 10),
                                                      child: Row(
                                                        mainAxisAlignment:
                                                            MainAxisAlignment
                                                                .start,
                                                        crossAxisAlignment:
                                                            CrossAxisAlignment
                                                                .start,
                                                        children: [
                                                          Container(
                                                            height: 60,
                                                            width: 60,
                                                            alignment: Alignment
                                                                .topLeft,
                                                            decoration:
                                                                BoxDecoration(
                                                                    image:
                                                                        DecorationImage(
                                                                      // image: AssetImage(
                                                                      //     'assets/TefaBakery.jpg'),
                                                                      image: NetworkImage(Api
                                                                              .gambar +
                                                                          menuData
                                                                              .picture
                                                                              .toString()),
                                                                      fit: BoxFit
                                                                          .cover,
                                                                    ),
                                                                    borderRadius:
                                                                        BorderRadius.circular(
                                                                            10)),
                                                          ),
                                                          SizedBox(
                                                            width: 10,
                                                          ),
                                                          Expanded(
                                                            child: Column(
                                                              mainAxisAlignment:
                                                                  MainAxisAlignment
                                                                      .center,
                                                              crossAxisAlignment:
                                                                  CrossAxisAlignment
                                                                      .start,
                                                              children: [
                                                                Row(
                                                                  mainAxisAlignment:
                                                                      MainAxisAlignment
                                                                          .spaceBetween,
                                                                  children: [
                                                                    Text(
                                                                      maxLines:
                                                                          1,
                                                                      overflow:
                                                                          TextOverflow
                                                                              .ellipsis,
                                                                      menuData.name ??
                                                                          '',
                                                                      style: TextStyle(
                                                                          fontSize: textScaleFactor <= 1.15
                                                                              ? 15
                                                                              : 12,
                                                                          color: Colors
                                                                              .black,
                                                                          fontWeight:
                                                                              FontWeight.bold),
                                                                    ),
                                                                    SizedBox(
                                                                      height:
                                                                          25,
                                                                      width: 25,
                                                                      child:
                                                                          InkWell(
                                                                        onTap:
                                                                            () {
                                                                          homeController.removeDetailTransactionByMenuId(menuData
                                                                              .menuId
                                                                              .toString());
                                                                        },
                                                                        child:
                                                                            Container(
                                                                          padding:
                                                                              EdgeInsets.zero,
                                                                          child:
                                                                              Center(
                                                                            child:
                                                                                Icon(
                                                                              Icons.delete,
                                                                              color: Colors.black,
                                                                              size: 18,
                                                                            ),
                                                                          ),
                                                                        ),
                                                                      ),
                                                                    ),
                                                                  ],
                                                                ),
                                                                Obx(
                                                                  () => Text(
                                                                    homeController
                                                                        .calculateSubtotal(
                                                                          int.parse(menuData
                                                                              .price
                                                                              .toString()),
                                                                          menuData
                                                                              .menuId
                                                                              .toString(),
                                                                        )
                                                                        .toRupiah(),
                                                                    style: GoogleFonts
                                                                        .poppins(
                                                                      fontSize: textScaleFactor <=
                                                                              1.15
                                                                          ? 10
                                                                          : 12,
                                                                      color: Colors
                                                                          .black,
                                                                    ),
                                                                  ),
                                                                ),
                                                                SizedBox(
                                                                  height: 7,
                                                                ),
                                                                Row(
                                                                  mainAxisAlignment:
                                                                      MainAxisAlignment
                                                                          .spaceBetween,
                                                                  children: [
                                                                    Row(
                                                                      mainAxisAlignment:
                                                                          MainAxisAlignment
                                                                              .spaceBetween,
                                                                      children: [
                                                                        Container(
                                                                          decoration: BoxDecoration(
                                                                              color: Color(0xFFFDFF2EC),
                                                                              borderRadius: BorderRadius.circular(2)),
                                                                          child:
                                                                              InkWell(
                                                                            onTap:
                                                                                () async {
                                                                              SharedPreferences prefs = await SharedPreferences.getInstance();
                                                                              String? catatan = prefs.getString('catatan');
                                                                              print(catatan);
                                                                              reduceMenu();
                                                                              // homeController.subtractQuantity(menuData.idMenu!);
                                                                            },
                                                                            child:
                                                                                Icon(
                                                                              color: Color(0xFFF488D7A),
                                                                              Icons.remove,
                                                                              size: 16.0,
                                                                            ),
                                                                          ),
                                                                        ),
                                                                        Obx(
                                                                          () =>
                                                                              Padding(
                                                                            padding:
                                                                                const EdgeInsets.only(left: 10, right: 10),
                                                                            child: Text(
                                                                                // '${homeController.itemQuantities[menuData.idMenu] ?? 1}', // Tampilkan kuantitas dari map
                                                                                '${homeController.itemQuantities[menuId] ?? 1}',
                                                                                style: GoogleFonts.poppins(
                                                                                  fontSize: textScaleFactor <= 1.15 ? 10 : 12,
                                                                                )),
                                                                          ),
                                                                        ),
                                                                        Container(
                                                                          decoration: BoxDecoration(
                                                                              color: Color(0xFFF488D7A),
                                                                              borderRadius: BorderRadius.circular(2)),
                                                                          child:
                                                                              InkWell(
                                                                            onTap:
                                                                                () {
                                                                              // homeController.addQuantity(menuData.idMenu!);
                                                                              addMenu();
                                                                              print(textScaleFactor);
                                                                            },
                                                                            child:
                                                                                Icon(
                                                                              color: Color(0xFFFDFF2EC),
                                                                              Icons.add,
                                                                              size: 16.0,
                                                                            ),
                                                                          ),
                                                                        ),
                                                                      ],
                                                                    ),
                                                                  ],
                                                                )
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
                                        ))
                                  ],
                                ),
                              )),
                          Expanded(
                              flex: 1,
                              child: Container(
                                child: Column(
                                  mainAxisAlignment:
                                      MainAxisAlignment.spaceEvenly,
                                  children: [
                                    Divider(
                                      height: 2,
                                      color: Colors.black38,
                                      thickness: 1,
                                      indent:
                                          23, //spacing at the start of divider
                                      endIndent: 23,
                                    ),
                                    Padding(
                                      padding: const EdgeInsets.only(
                                          left: 20, right: 20),
                                      child: Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Row(
                                            mainAxisAlignment:
                                                MainAxisAlignment.center,
                                            crossAxisAlignment:
                                                CrossAxisAlignment.center,
                                            children: [
                                              Text(
                                                "Jumlah :",
                                                style: GoogleFonts.poppins(
                                                    textStyle: TextStyle(
                                                        fontSize:
                                                            textScaleFactor <=
                                                                    1.15
                                                                ? 13
                                                                : 12,
                                                        fontWeight:
                                                            FontWeight.w400)),
                                              ),
                                              SizedBox(
                                                width: 10,
                                              ),
                                              Obx(
                                                () => Text(
                                                  '${homeController.detailTransaction.length ?? 0}',
                                                  style: GoogleFonts.poppins(
                                                      textStyle: TextStyle(
                                                          fontSize:
                                                              textScaleFactor <=
                                                                      1.15
                                                                  ? 13
                                                                  : 12,
                                                          fontWeight:
                                                              FontWeight.w400)),
                                                ),
                                              )
                                            ],
                                          ),
                                          Row(
                                            mainAxisAlignment:
                                                MainAxisAlignment.center,
                                            crossAxisAlignment:
                                                CrossAxisAlignment.center,
                                            children: [
                                              Text(
                                                "Total :",
                                                style: GoogleFonts.poppins(
                                                    textStyle: TextStyle(
                                                        fontSize:
                                                            textScaleFactor <=
                                                                    1.15
                                                                ? 13
                                                                : 12,
                                                        fontWeight:
                                                            FontWeight.w400)),
                                              ),
                                              SizedBox(
                                                width: 10,
                                              ),
                                              Obx(
                                                () => Text(
                                                  homeController.totalPrice
                                                      .toRupiah(),
                                                  style: GoogleFonts.poppins(
                                                      textStyle: TextStyle(
                                                          fontSize:
                                                              textScaleFactor <=
                                                                      1.15
                                                                  ? 13
                                                                  : 12,
                                                          fontWeight:
                                                              FontWeight.w400)),
                                                ),
                                              )
                                            ],
                                          ),
                                        ],
                                      ),
                                    ),
                                  ],
                                ),
                              )),
                          Expanded(
                              flex: 3,
                              child: Container(
                                child: Column(
                                  children: [
                                    Padding(
                                      padding: const EdgeInsets.only(
                                          top: 10, right: 20, left: 20),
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
                                        onPressed: () {
                                          if (homeController
                                                  .detailTransaction.length ==
                                              0) {
                                            Get.snackbar(
                                              'Peringatan',
                                              'Pilih menu terlebih dahulu',
                                              colorText: Colors.black,
                                              duration: Duration(seconds: 2),
                                              snackPosition: SnackPosition.TOP,
                                            );
                                          } else {
                                            Get.to(DetailView());
                                            homeController.getNoMeja();
                                          }
                                        },
                                        child: Text(
                                          'Lanjutkan',
                                          style: GoogleFonts.poppins(
                                            textStyle: TextStyle(
                                              fontSize: textScaleFactor <= 1.15
                                                  ? 13
                                                  : 12,
                                              fontWeight: FontWeight.bold,
                                              color: Color(0xFFF488D7A),
                                            ),
                                          ),
                                        ),
                                      ),
                                    ),
                                    Padding(
                                      padding: const EdgeInsets.only(
                                          top: 10, right: 20, left: 20),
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
                                          homeController
                                              .clearAllDetailTransactions();
                                        },
                                        child: Text(
                                          'Hapus Semua',
                                          style: GoogleFonts.poppins(
                                            textStyle: TextStyle(
                                              fontSize: textScaleFactor <= 1.15
                                                  ? 13
                                                  : 12,
                                              fontWeight: FontWeight.bold,
                                              color: Colors.white,
                                            ),
                                          ),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                              ))
                        ],
                      ),
                    )),
              ],
            )),
      ),
    );
  }
}

class MyTabBarDelegate extends SliverPersistentHeaderDelegate {
  final TabBar _tabBar;

  MyTabBarDelegate(this._tabBar);

  @override
  double get minExtent => _tabBar.preferredSize.height;
  @override
  double get maxExtent => _tabBar.preferredSize.height;

  @override
  Widget build(
      BuildContext context, double shrinkOffset, bool overlapsContent) {
    return Container(
        decoration: BoxDecoration(
          // color: Colors.blue,
          // gradient: LinearGradient(
          //   begin: Alignment.topCenter,
          //   end: Alignment.bottomCenter,
          //   colors: [Color(0xFFEDFBFF), Color(0xFFE7F8FD)],
          // ),

          color: Color(0xFFFDFF2EC),
        ),
        child: _tabBar);
  }

  @override
  bool shouldRebuild(covariant SliverPersistentHeaderDelegate oldDelegate) {
    return false;
  }
}

class DotTabIndicator extends Decoration {
  final double indicatorRadius;
  final Color color;

  DotTabIndicator({
    this.indicatorRadius = 4,
    this.color = Colors.blue,
  });

  @override
  _DotPainter createBoxPainter([VoidCallback? onChanged]) {
    return _DotPainter(this, onChanged!);
  }
}

class _DotPainter extends BoxPainter {
  final DotTabIndicator decoration;

  _DotPainter(this.decoration, VoidCallback onChanged)
      : assert(decoration != null),
        super(onChanged);

  @override
  void paint(Canvas canvas, Offset offset, ImageConfiguration configuration) {
    assert(configuration.size != null);
    final Rect rect = Offset(
          offset.dx +
              (configuration.size!.width / 2) -
              decoration.indicatorRadius,
          offset.dy +
              configuration.size!.height -
              decoration.indicatorRadius * 3,
        ) &
        Size(
          decoration.indicatorRadius * 2,
          decoration.indicatorRadius * 2,
        );

    final Paint paint = Paint();
    paint.color = decoration.color;
    paint.style = PaintingStyle.fill;

    canvas.drawCircle(rect.center, decoration.indicatorRadius, paint);
  }
}
