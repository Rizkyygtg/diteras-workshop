// import 'package:dikantin/app/modules/utils/formatDate.dart';
// ignore_for_file: iterable_contains_unrelated_type, prefer_const_constructors

import 'package:dikasir/app/modules/home/controllers/minuman_controller.dart';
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

class Minuman extends StatefulWidget {
  Minuman({Key? key}) : super(key: key);

  @override
  State<Minuman> createState() => _MinumanState();
}

class _MinumanState extends State<Minuman> {
  final MinumanController controller = Get.put(MinumanController());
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
      backgroundColor: Color(0xFFFDFF2EC),
      body: MediaQuery(
        data: query.copyWith(
            textScaleFactor: query.textScaleFactor.clamp(1.0, 1.15)),
        child: RefreshIndicator(
          onRefresh: () async {
            await controller.refreshData();
          },
          child: Padding(
            padding: const EdgeInsets.all(22),
            child: Container(
              height: mediaHeight,
              decoration: BoxDecoration(
                color: Color.fromARGB(255, 192, 225, 215),
                borderRadius: BorderRadius.circular(10),
              ),
              child: SingleChildScrollView(
                child: Container(
                  padding: EdgeInsets.all(10),
                  child: Column(
                    children: [
                      SizedBox(
                        height: MediaQuery.of(context).size.height * 0.005,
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
                                  crossAxisCount: 3,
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
                                            borderRadius:
                                                const BorderRadius.all(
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
                                crossAxisCount: 3,
                                mainAxisSpacing: 10,
                                crossAxisSpacing: 10,
                              ),
                              itemCount: controller.searchResults.length,
                              shrinkWrap: true,
                              physics: ScrollPhysics(),
                              itemBuilder: (BuildContext context, int index) {
                                final menuData =
                                    controller.searchResults[index];
                                final harga = menuData.harga ?? 0;
                                void addMenu() {
                                  Map<String, dynamic> data = {
                                    "id": menuData.idMenu,
                                    "name": menuData.nama,
                                    "category": menuData.kategori,
                                    "price": menuData.harga,
                                    "picture": menuData.foto,
                                  };
                                  homeController.addMenuToTransaction(data);
                                }

                                return Card(
                                  clipBehavior: Clip.antiAlias,
                                  elevation: 0,
                                  color: Colors.transparent,
                                  shape: RoundedRectangleBorder(
                                    borderRadius:
                                        BorderRadius.all(Radius.circular(10)),
                                    side:
                                        BorderSide(color: Colors.grey.shade200),
                                  ),
                                  child: InkWell(
                                    onTap: () {
                                      addMenu();
                                    },
                                    child: Container(
                                      decoration: BoxDecoration(
                                        color: Colors.white,
                                        borderRadius:
                                            BorderRadius.circular(10.0),
                                        boxShadow: [
                                          BoxShadow(
                                            color: const Color.fromARGB(
                                                    255, 0, 0, 0)
                                                .withOpacity(
                                                    0.5), // Warna bayangan
                                            spreadRadius:
                                                2, // Menyebar ke arah luar
                                            blurRadius: 10, // Radius blur
                                            offset: Offset(
                                                0, 2), // Offset bayangan (x, y)
                                          ),
                                        ],
                                      ),
                                      child: Column(
                                        children: [
                                          Padding(
                                            padding: const EdgeInsets.fromLTRB(
                                                10, 10, 10, 0),
                                            child: Container(
                                              height: 110,
                                              width: double.infinity,
                                              padding: const EdgeInsets.all(10),
                                              decoration: BoxDecoration(
                                                image: DecorationImage(
                                                  // image: NetworkImage(Api.gambar +
                                                  //     menuData.foto.toString()),
                                                  image: AssetImage(
                                                      'assets/TefaBakery.jpg'),
                                                  fit: BoxFit.cover,
                                                ),
                                                borderRadius: BorderRadius.all(
                                                    Radius.circular(8)),
                                              ),
                                              alignment: Alignment.topRight,
                                            ),
                                          ),
                                          Expanded(
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              mainAxisAlignment:
                                                  MainAxisAlignment.spaceEvenly,
                                              children: [
                                                Padding(
                                                  padding:
                                                      const EdgeInsets.only(
                                                          left: 10),
                                                  child: Align(
                                                    alignment:
                                                        Alignment.topLeft,
                                                    child: Text(
                                                        maxLines: 1,
                                                        overflow: TextOverflow
                                                            .ellipsis,
                                                        menuData.nama ?? '',
                                                        style: GoogleFonts.poppins(
                                                            fontSize:
                                                                textScaleFactor <=
                                                                        1.15
                                                                    ? 17
                                                                    : 12,
                                                            color: Colors.black,
                                                            fontWeight:
                                                                FontWeight
                                                                    .w700)),
                                                  ),
                                                ),
                                                Padding(
                                                  padding:
                                                      const EdgeInsets.only(
                                                          bottom: 5, left: 10),
                                                  child: Align(
                                                    alignment:
                                                        Alignment.bottomLeft,
                                                    child: Text(
                                                        harga.toRupiah(),
                                                        style: GoogleFonts.poppins(
                                                            fontSize:
                                                                textScaleFactor <=
                                                                        1.15
                                                                    ? 15
                                                                    : 12,
                                                            color: Colors.black,
                                                            fontWeight:
                                                                FontWeight
                                                                    .w400)),
                                                  ),
                                                ),
                                              ],
                                            ),
                                          )
                                        ],
                                      ),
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
        ),
      ),
    );
  }
}
