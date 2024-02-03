// import 'package:dikantin/app/modules/utils/formatDate.dart';
// ignore_for_file: iterable_contains_unrelated_type, prefer_const_constructors

import 'package:dikasir/app/modules/utils/formatDate.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:lottie/lottie.dart';
import 'package:shimmer/shimmer.dart';
// import '../../data/providers/services.dart';
import '../../data/providers/services.dart';
import '../customerOrders/controllers/customer_orders_controller.dart';
import '../home/controllers/home_controller.dart';
import '../home/controllers/semua_controller.dart';

class Semua extends StatefulWidget {
  Semua({Key? key}) : super(key: key);

  @override
  State<Semua> createState() => _SemuaState();
}

class _SemuaState extends State<Semua> {
  final SemuaController controller = Get.put(SemuaController());
  final HomeController homeController = Get.find<HomeController>();

  @override
  Widget build(BuildContext context) {
    double textScaleFactor = MediaQuery.of(context).textScaleFactor;
    final app = PreferredSize(
      preferredSize: Size.fromHeight(0), // Set the preferred height to 0
      child: AppBar(
        elevation: 0, // Remove the shadow
        backgroundColor: const Color.fromARGB(255, 244, 244, 244),
      ),
    );

    final mediaHeight =
        MediaQuery.of(context).size.height - MediaQuery.of(context).padding.top;

    final mediaWidth = MediaQuery.of(context).size.width;
    final query = MediaQuery.of(context);
    print('textscalefactor: ${query.textScaleFactor}');
    print('devicePixelRatio: ${query.devicePixelRatio}');

    return Scaffold(
      body: MediaQuery(
        data: query.copyWith(
            textScaleFactor: query.textScaleFactor.clamp(1.0, 1.15)),
        child: RefreshIndicator(
          onRefresh: () async {
            await controller.refreshData();
          },
          child: SingleChildScrollView(
            child: Container(
              padding: EdgeInsets.all(10),
              child: Column(
                children: [
                  SizedBox(
                    height: MediaQuery.of(context).size.height * 0.020,
                  ),
                  Container(
                    child: Obx(() {
                      if (controller.isLoading.value) {
                        return Shimmer.fromColors(
                          baseColor:
                              Colors.grey[300]!, // Warna base untuk Shimmer
                          highlightColor: Colors
                              .grey[100]!, // Warna highlight untuk Shimmer
                          child: GridView.builder(
                            padding: EdgeInsets.zero,
                            gridDelegate:
                                SliverGridDelegateWithFixedCrossAxisCount(
                              childAspectRatio: 0.93,
                              crossAxisCount: 4,
                              mainAxisSpacing: 10,
                              crossAxisSpacing: 10,
                            ),
                            itemCount: 10,
                            shrinkWrap: true,
                            physics: ScrollPhysics(),
                            itemBuilder: (BuildContext context, int index) {
                              return Container(
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(10),
                                  color: Colors.white,
                                ),
                                child: Column(
                                  children: [
                                    Card(
                                      clipBehavior: Clip.antiAlias,
                                      elevation: 4,
                                      shape: RoundedRectangleBorder(
                                        borderRadius: const BorderRadius.all(
                                            Radius.circular(10)),
                                        side: BorderSide(
                                            color: Colors.grey.shade200),
                                      ),
                                    )
                                  ],
                                ),
                              );
                            },
                          ),
                        );
                      } else if (controller.searchResults.isEmpty) {
                        return Container(
                          height: mediaHeight * 0.35,
                          child: Center(
                            child: Lottie.asset('assets/search.json',
                                repeat: false),
                          ),
                        );
                      } else {
                        return GridView.builder(
                          gridDelegate:
                              SliverGridDelegateWithFixedCrossAxisCount(
                            childAspectRatio: 0.93,
                            crossAxisCount: 4,
                            mainAxisSpacing: 10,
                            crossAxisSpacing: 10,
                          ),
                          itemCount: controller.searchResults.length,
                          shrinkWrap: true,
                          physics: ScrollPhysics(),
                          itemBuilder: (BuildContext context, int index) {
                            final menuData = controller.searchResults[index];
                            final harga = menuData.harga ?? 0;
                            return Card(
                              clipBehavior: Clip.antiAlias,
                              elevation: 0,
                              color: Colors.transparent,
                              shape: RoundedRectangleBorder(
                                borderRadius:
                                    BorderRadius.all(Radius.circular(10)),
                                side: BorderSide(color: Colors.grey.shade200),
                              ),
                              child: Container(
                                decoration: BoxDecoration(
                                  color: Colors.white,
                                  borderRadius: BorderRadius.circular(10.0),
                                  boxShadow: [
                                    BoxShadow(
                                      color: const Color.fromARGB(255, 0, 0, 0)
                                          .withOpacity(0.5), // Warna bayangan
                                      spreadRadius: 2, // Menyebar ke arah luar
                                      blurRadius: 10, // Radius blur
                                      offset: Offset(
                                          0, 2), // Offset bayangan (x, y)
                                    ),
                                  ],
                                ),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Padding(
                                      padding: const EdgeInsets.fromLTRB(
                                          10, 10, 10, 0),
                                      child: Container(
                                        height: 135,
                                        width: double.infinity,
                                        padding: const EdgeInsets.all(10),
                                        decoration: BoxDecoration(
                                          image: DecorationImage(
                                            image: NetworkImage(Api.gambar +
                                                menuData.foto.toString()),
                                            fit: BoxFit.cover,
                                          ),
                                          borderRadius: BorderRadius.all(
                                              Radius.circular(8)),
                                        ),
                                        alignment: Alignment.topRight,
                                      ),
                                    ),
                                    Expanded(
                                      child: Padding(
                                        padding: const EdgeInsets.fromLTRB(
                                            10, 6, 10, 10),
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          mainAxisAlignment:
                                              MainAxisAlignment.spaceEvenly,
                                          children: [
                                            Align(
                                              alignment: Alignment.center,
                                              child: Text(
                                                maxLines: 1,
                                                overflow: TextOverflow.ellipsis,
                                                menuData.nama ?? '',
                                                style: TextStyle(
                                                  fontSize: 20,
                                                  color: Colors.black,
                                                  fontWeight: FontWeight.bold,
                                                ),
                                              ),
                                            ),
                                            Padding(
                                              padding: const EdgeInsets.only(
                                                  bottom: 5),
                                              child: Align(
                                                alignment: Alignment.center,
                                                child: Text(
                                                  harga.toRupiah(),
                                                  style: TextStyle(
                                                    fontSize: 16,
                                                    color: Colors.black,
                                                    fontWeight: FontWeight.w500,
                                                  ),
                                                ),
                                              ),
                                            ),
                                            Obx(
                                              () {
                                                if (homeController.id.value !=
                                                    "") {
                                                  return Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Container(
                                                        width:
                                                            mediaHeight / 4.5,
                                                        height: 35,
                                                        decoration:
                                                            BoxDecoration(
                                                          border: Border.all(
                                                              color: Color(
                                                                  0xFF969696),
                                                              width: 1.2),
                                                          borderRadius:
                                                              BorderRadius.all(
                                                                  Radius
                                                                      .circular(
                                                                          8)),
                                                        ),
                                                        // color: Colors.amber,
                                                        child: Padding(
                                                          padding:
                                                              const EdgeInsets
                                                                  .only(
                                                                  left: 10,
                                                                  right: 10),
                                                          child: Row(
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .spaceBetween,
                                                            children: [
                                                              Container(
                                                                decoration: BoxDecoration(
                                                                    color: Color(
                                                                        0xFFD0E0FE),
                                                                    borderRadius:
                                                                        BorderRadius.circular(
                                                                            5)),
                                                                child: InkWell(
                                                                  onTap:
                                                                      () async {
                                                                    SharedPreferences
                                                                        prefs =
                                                                        await SharedPreferences
                                                                            .getInstance();
                                                                    String?
                                                                        catatan =
                                                                        prefs.getString(
                                                                            'catatan');
                                                                    print(
                                                                        catatan);
                                                                    homeController
                                                                        .subtractQuantity(
                                                                            menuData.idMenu!);
                                                                  },
                                                                  child: Icon(
                                                                    color: Colors
                                                                        .blue,
                                                                    Icons
                                                                        .remove,
                                                                    size: 20.0,
                                                                  ),
                                                                ),
                                                              ),
                                                              Text(
                                                                  '${homeController.itemQuantities[menuData.idMenu] ?? 1}', // Tampilkan kuantitas dari map

                                                                  style: GoogleFonts
                                                                      .poppins(
                                                                    fontSize:
                                                                        textScaleFactor <=
                                                                                1.15
                                                                            ? 15
                                                                            : 12,
                                                                  )),
                                                              Container(
                                                                decoration: BoxDecoration(
                                                                    color: Colors
                                                                        .blue,
                                                                    borderRadius:
                                                                        BorderRadius.circular(
                                                                            5)),
                                                                child: InkWell(
                                                                  onTap: () {
                                                                    homeController
                                                                        .addQuantity(
                                                                            menuData.idMenu!);
                                                                    print(
                                                                        textScaleFactor);
                                                                  },
                                                                  child: Icon(
                                                                    color: Colors
                                                                        .white,
                                                                    Icons.add,
                                                                    size: 20.0,
                                                                  ),
                                                                ),
                                                              ),
                                                            ],
                                                          ),
                                                        ),
                                                      ),
                                                      Align(
                                                          alignment: Alignment
                                                              .bottomRight,
                                                          child: SizedBox(
                                                            height: 35,
                                                            width: 35,
                                                            child: InkWell(
                                                              onTap: () {
                                                                homeController
                                                                    .removeFromCart(
                                                                        menuData);
                                                              },
                                                              child: Container(
                                                                padding:
                                                                    EdgeInsets
                                                                        .zero,
                                                                decoration:
                                                                    BoxDecoration(
                                                                  color: Colors
                                                                      .red, // Sesuaikan dengan warna yang diinginkan
                                                                  borderRadius:
                                                                      BorderRadius
                                                                          .circular(
                                                                              8.0), // Sesuaikan dengan radius yang diinginkan
                                                                ),
                                                                child: Center(
                                                                  child: Icon(
                                                                    Icons
                                                                        .delete,
                                                                    color: Colors
                                                                        .white,
                                                                    size: 18,
                                                                  ),
                                                                ),
                                                              ),
                                                            ),
                                                          )),
                                                    ],
                                                  );
                                                } else if (homeController
                                                    .cartList
                                                    .contains(menuData)) {
                                                  return Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Container(
                                                        width:
                                                            mediaHeight / 4.5,
                                                        height: 35,
                                                        decoration:
                                                            BoxDecoration(
                                                          border: Border.all(
                                                              color: Color(
                                                                  0xFF969696),
                                                              width: 1.2),
                                                          borderRadius:
                                                              BorderRadius.all(
                                                                  Radius
                                                                      .circular(
                                                                          8)),
                                                        ),
                                                        // color: Colors.amber,
                                                        child: Padding(
                                                          padding:
                                                              const EdgeInsets
                                                                  .only(
                                                                  left: 10,
                                                                  right: 10),
                                                          child: Row(
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .spaceBetween,
                                                            children: [
                                                              Container(
                                                                decoration: BoxDecoration(
                                                                    color: Color(
                                                                        0xFFD0E0FE),
                                                                    borderRadius:
                                                                        BorderRadius.circular(
                                                                            5)),
                                                                child: InkWell(
                                                                  onTap:
                                                                      () async {
                                                                    SharedPreferences
                                                                        prefs =
                                                                        await SharedPreferences
                                                                            .getInstance();
                                                                    String?
                                                                        catatan =
                                                                        prefs.getString(
                                                                            'catatan');
                                                                    print(
                                                                        catatan);
                                                                    homeController
                                                                        .subtractQuantity(
                                                                            menuData.idMenu!);
                                                                  },
                                                                  child: Icon(
                                                                    color: Colors
                                                                        .blue,
                                                                    Icons
                                                                        .remove,
                                                                    size: 20.0,
                                                                  ),
                                                                ),
                                                              ),
                                                              Text(
                                                                  '${homeController.itemQuantities[menuData.idMenu] ?? 1}', // Tampilkan kuantitas dari map

                                                                  style: GoogleFonts
                                                                      .poppins(
                                                                    fontSize:
                                                                        textScaleFactor <=
                                                                                1.15
                                                                            ? 15
                                                                            : 12,
                                                                  )),
                                                              Container(
                                                                decoration: BoxDecoration(
                                                                    color: Colors
                                                                        .blue,
                                                                    borderRadius:
                                                                        BorderRadius.circular(
                                                                            5)),
                                                                child: InkWell(
                                                                  onTap: () {
                                                                    homeController
                                                                        .addQuantity(
                                                                            menuData.idMenu!);
                                                                    print(
                                                                        textScaleFactor);
                                                                  },
                                                                  child: Icon(
                                                                    color: Colors
                                                                        .white,
                                                                    Icons.add,
                                                                    size: 20.0,
                                                                  ),
                                                                ),
                                                              ),
                                                            ],
                                                          ),
                                                        ),
                                                      ),
                                                      Align(
                                                          alignment: Alignment
                                                              .bottomRight,
                                                          child: SizedBox(
                                                            height: 35,
                                                            width: 35,
                                                            child: InkWell(
                                                              onTap: () {
                                                                homeController
                                                                    .removeFromCart(
                                                                        menuData);
                                                              },
                                                              child: Container(
                                                                padding:
                                                                    EdgeInsets
                                                                        .zero,
                                                                decoration:
                                                                    BoxDecoration(
                                                                  color: Colors
                                                                      .red, // Sesuaikan dengan warna yang diinginkan
                                                                  borderRadius:
                                                                      BorderRadius
                                                                          .circular(
                                                                              8.0), // Sesuaikan dengan radius yang diinginkan
                                                                ),
                                                                child: Center(
                                                                  child: Icon(
                                                                    Icons
                                                                        .delete,
                                                                    color: Colors
                                                                        .white,
                                                                    size: 18,
                                                                  ),
                                                                ),
                                                              ),
                                                            ),
                                                          )),
                                                    ],
                                                  );
                                                } else {
                                                  return Align(
                                                      alignment:
                                                          Alignment.bottomRight,
                                                      child: SizedBox(
                                                        height: 35,
                                                        width: 35,
                                                        child: InkWell(
                                                          onTap: () {
                                                            homeController
                                                                .addToCart(
                                                                    menuData);
                                                          },
                                                          child: Container(
                                                            padding:
                                                                EdgeInsets.zero,
                                                            decoration:
                                                                BoxDecoration(
                                                              color: Colors
                                                                  .blue, // Sesuaikan dengan warna yang diinginkan
                                                              borderRadius:
                                                                  BorderRadius
                                                                      .circular(
                                                                          20.0), // Sesuaikan dengan radius yang diinginkan
                                                            ),
                                                            child: Center(
                                                              child: Icon(
                                                                Icons.add,
                                                                color: Colors
                                                                    .white,
                                                                size: 18,
                                                              ),
                                                            ),
                                                          ),
                                                        ),
                                                      ));
                                                }
                                              },
                                            )
                                          ],
                                        ),
                                      ),
                                    )
                                  ],
                                ),
                              ),
                            );
                          },
                        );
                      }
                    }),
                  )
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}
