import 'package:dikasir/app/modules/konfimasiPesanan/controllers/konfimasi_pesanan_controller.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:lottie/lottie.dart';
import 'package:shimmer/shimmer.dart';

class WaitingCook extends StatefulWidget {
  const WaitingCook({Key? key}) : super(key: key);

  @override
  State<WaitingCook> createState() => _WaitingCookStateState();
}

class _WaitingCookStateState extends State<WaitingCook> {
  KonfimasiPesananController controller =
      Get.find<KonfimasiPesananController>();
  // ProfileController profileController = Get.find<ProfileController>();

  @override
  Widget build(BuildContext context) {
    double textScaleFactor = MediaQuery.of(context).textScaleFactor;
    final query = MediaQuery.of(context);

    return MediaQuery(
      data: query.copyWith(
          textScaleFactor: query.textScaleFactor.clamp(1.0, 1.15)),
      child: RefreshIndicator(
        onRefresh: () async => await controller.loadProses(),
        child: CustomScrollView(
          slivers: [
            SliverList(
              delegate: SliverChildListDelegate([
                content(context),
              ]),
            )
          ],
        ),
      ),
    );
  }

  Widget content(BuildContext context) {
    double textScaleFactor = MediaQuery.of(context).textScaleFactor;
    final mediaHeight =
        MediaQuery.of(context).size.height - MediaQuery.of(context).padding.top;

    final mediaWidth = MediaQuery.of(context).size.width;
    return Container(
      child: Obx(() {
        if (controller.isLoading.value) {
          return ListView.builder(
            itemCount: 3,
            physics: NeverScrollableScrollPhysics(),
            shrinkWrap: true,
            itemBuilder: (BuildContext context, int index) {
              // final orderData = controller.pesananProses.data![index];
              // final totalHarga = (orderData.transaksi?.totalHarga ?? 0);
              return GestureDetector(
                onTap: () {
                  // Get.to(DetailTransaksiView(),
                  //     arguments: orderData.transaksi?.kodeTr);
                },
                child: Padding(
                    padding: const EdgeInsets.only(
                        top: 20, left: 20, right: 20, bottom: 5),
                    child: Container(
                      decoration: BoxDecoration(
                        color: Colors.white,
                        borderRadius: BorderRadius.circular(10.0),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.grey.withOpacity(0.3),
                            spreadRadius: 5,
                            blurRadius: 7,
                            offset: Offset(0, 3), // changes position of shadow
                          ),
                        ],
                      ),
                      child: Column(
                        children: [
                          Padding(
                            padding: const EdgeInsets.fromLTRB(20, 10, 20, 5),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Text(
                                  "Sate Ayam 4T Mumer",
                                  style: GoogleFonts.poppins(
                                    textStyle: TextStyle(
                                      fontSize: 17,
                                      color: Colors.black,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                                ),
                                Container(
                                    decoration: BoxDecoration(
                                      color: Color(0xFFF9F9F9),
                                      borderRadius: BorderRadius.circular(5),
                                      boxShadow: [
                                        BoxShadow(
                                          color: Colors.grey.withOpacity(0.2),
                                          spreadRadius: 1,
                                          blurRadius: 0,
                                          offset: Offset(0,
                                              0), // changes the position of shadow
                                        ),
                                      ],
                                    ),
                                    height: mediaHeight / 11,
                                    width: mediaWidth / 15,
                                    child: Image(
                                      image: AssetImage(
                                          "assets/logo_dikantin.png"),
                                    )),
                              ],
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.fromLTRB(0, 10, 0, 10),
                            child: Divider(
                              height: 2,
                              color: Color.fromARGB(255, 228, 228, 228),
                              thickness: 1.6,
                              indent: 23,
                              endIndent: 23,
                            ),
                          ),
                          Container(
                            padding: EdgeInsets.fromLTRB(20, 10, 20, 10),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Container(
                                  child: Row(
                                    children: [
                                      Column(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Text(
                                            "Kode Transaksi",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            "TRK10243262736",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.w600,
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                      SizedBox(
                                        width: 20,
                                      ),
                                      Column(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Text(
                                            "tanggal",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            "10 - 10 - 2023",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.w600,
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                      SizedBox(
                                        width: 20,
                                      ),
                                      Column(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Text(
                                            "Jam",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            "10:24",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.w600,
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                      SizedBox(
                                        width: 20,
                                      ),
                                      Column(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Text(
                                            "Status",
                                            style: GoogleFonts.poppins(
                                              fontSize: 14,
                                              color: Colors.black,
                                              fontWeight: FontWeight.normal,
                                            ),
                                          ),
                                          Text(
                                            "sedang di masak",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.red,
                                                fontWeight: FontWeight.w600,
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                                Container(
                                  child: Row(
                                    children: [
                                      Column(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Text(
                                            "Total QTY",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            "3",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.w600,
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                      SizedBox(
                                        width: 20,
                                      ),
                                      Column(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Text(
                                            "Sub Total",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            "RP. 10000",
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize: 14,
                                                color: Colors.black,
                                                fontWeight: FontWeight.w600,
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.only(top: 12, bottom: 5),
                            child: Divider(
                              height: 2,
                              color: Color.fromARGB(255, 228, 228, 228),
                              thickness: 1.6,
                              indent: 23,
                              endIndent: 23,
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.fromLTRB(20, 10, 20, 5),
                            child: Align(
                              alignment: Alignment.bottomRight,
                              child: ElevatedButton(
                                style: ElevatedButton.styleFrom(
                                  backgroundColor: Colors.white,
                                  primary: Colors
                                      .blue, // Warna latar belakang tombol
                                  onPrimary: Colors
                                      .white, // Warna teks tombol saat di atas latar belakang
                                  elevation:
                                      0, // Jarak bayangan tombol (0 untuk menghapus bayangan)
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(
                                        8.0), // Sesuaikan dengan radius yang diinginkan
                                    side: BorderSide(
                                        color:
                                            Colors.blue), // Warna tepi tombol
                                  ), // Menampilkan kursor yang sesuai saat tombol dalam keadaan aktif
                                ),
                                onPressed: () async {},
                                child: Text(
                                  "Selesai",
                                  style: GoogleFonts.poppins(
                                    textStyle: TextStyle(
                                      fontSize: 14,
                                      color: Colors.blue,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                                ),
                              ),
                            ),
                          ),
                        ],
                      ),
                    )),
              );
            },
          );
          // return Shimmer.fromColors(
          //   baseColor: Color(baseColorHex),
          //   highlightColor: Color(highlightColorHex),
          //   child: Padding(
          //     padding: const EdgeInsets.all(10),
          //     child: Container(
          //       height: mediaHeight,
          //       child: ListView.builder(
          //           physics: NeverScrollableScrollPhysics(),
          //           shrinkWrap: true,
          //           itemCount: 5,
          //           itemBuilder: (BuildContext context, index) {
          //             return Padding(
          //               padding: const EdgeInsets.all(8.0),
          //               child: Container(
          //                 height: mediaHeight * 0.25,
          //                 decoration: const BoxDecoration(
          //                   color: Colors.orange,
          //                   borderRadius: BorderRadius.all(
          //                     Radius.circular(
          //                       20,
          //                     ),
          //                   ),
          //                 ),
          //               ),
          //             );
          //           }),
          //     ),
          //   ),
          // );
        } else if (controller.pesananProses.data?.isEmpty ?? true) {
          return Container(
            height: mediaHeight * 0.25,
            child: Center(
              child: Lottie.asset('assets/notList.json', repeat: true),
            ),
          );
        } else {
          return Container();
          // return ListView.builder(
          //   itemCount: controller.pesananProses.data!.length,
          //   physics: NeverScrollableScrollPhysics(),
          //   shrinkWrap: true,
          //   itemBuilder: (BuildContext context, int index) {
          //     final orderData = controller.pesananProses.data![index];
          //     final totalHarga = (orderData.transaksi?.totalHarga ?? 0);
          //     return GestureDetector(
          //       onTap: () {
          //         Get.to(DetailTransaksiView(),
          //             arguments: orderData.transaksi?.kodeTr);
          //       },
          //       child: Padding(
          //         padding: const EdgeInsets.only(
          //             top: 10, left: 10, right: 10, bottom: 5),
          //         child: Card(
          //             color: Colors.white,
          //             key: ValueKey(
          //                 orderData.transaksi?.kodeTr), // Gunakan key unik
          //             shape: RoundedRectangleBorder(
          //               borderRadius: BorderRadius.circular(
          //                   10.0), // Sesuaikan dengan radius yang diinginkan
          //             ),
          //             elevation: 5,
          //             // color: Colors.red,
          //             child: Column(
          //               children: [
          //                 ListTile(
          //                   leading: CircleAvatar(
          //                     backgroundImage:
          //                         profileController.profile.value.data?.foto !=
          //                                 null
          //                             // ignore: dead_code
          //                             ? NetworkImage(
          //                                 Api.gambar +
          //                                     profileController
          //                                         .profile.value.data!.foto!
          //                                         .toString(),
          //                               ) as ImageProvider<Object>
          //                             : AssetImage("assets/logo_dikantin.png"),
          //                   ),
          //                   title: Text(
          //                     "#${orderData.transaksi!.kodeTr.toString()}",
          //                     style: GoogleFonts.poppins(
          //                         textStyle: TextStyle(
          //                             fontSize: 14,
          //                             color: Colors.black,
          //                             fontWeight: FontWeight.bold)),
          //                   ),
          //                   subtitle: Text(
          //                     orderData.transaksi!.tanggal.toString(),
          //                     style: GoogleFonts.poppins(
          //                         textStyle: TextStyle(
          //                             fontSize: 12,
          //                             fontWeight: FontWeight.normal)),
          //                   ),
          //                 ),
          //                 Container(
          //                   padding: EdgeInsets.all(10),
          //                   // color: Colors.blue,
          //                   child: Column(
          //                       mainAxisAlignment:
          //                           MainAxisAlignment.spaceAround,
          //                       children: [
          //                         Row(
          //                           mainAxisAlignment:
          //                               MainAxisAlignment.spaceBetween,
          //                           children: [
          //                             Text(
          //                               "Total Menu",
          //                               style: GoogleFonts.poppins(
          //                                   textStyle: TextStyle(
          //                                       fontSize: 14,
          //                                       color: Colors.black,
          //                                       fontWeight: FontWeight.normal)),
          //                             ),
          //                             Text(
          //                               "${orderData.transaksi!.detailTransaksi!.length.toString()} menu",
          //                               style: GoogleFonts.poppins(
          //                                   textStyle: TextStyle(
          //                                       fontSize: 14,
          //                                       color: Colors.black,
          //                                       fontWeight: FontWeight.bold)),
          //                             ),
          //                           ],
          //                         ),
          //                         Row(
          //                           mainAxisAlignment:
          //                               MainAxisAlignment.spaceBetween,
          //                           children: [
          //                             Text(
          //                               "Total",
          //                               style: GoogleFonts.poppins(
          //                                   textStyle: TextStyle(
          //                                       fontSize: 14,
          //                                       color: Colors.black,
          //                                       fontWeight: FontWeight.normal)),
          //                             ),
          //                             Text(
          //                               totalHarga.toRupiah(),
          //                               style: GoogleFonts.poppins(
          //                                   textStyle: TextStyle(
          //                                       fontSize: 14,
          //                                       color: Colors.black,
          //                                       fontWeight: FontWeight.bold)),
          //                             )
          //                           ],
          //                         ),
          //                         Row(
          //                           mainAxisAlignment:
          //                               MainAxisAlignment.spaceBetween,
          //                           children: [
          //                             Text("Status",
          //                                 style: GoogleFonts.poppins(
          //                                     fontSize: 14,
          //                                     color: Colors.black,
          //                                     fontWeight: FontWeight.normal)),
          //                             Text(
          //                               orderData.status
          //                                       .toString()
          //                                       .contains('null')
          //                                   ? ''
          //                                   : orderData.status.toString(),
          //                               style: GoogleFonts.poppins(
          //                                   textStyle: TextStyle(
          //                                       fontSize: 14,
          //                                       color: Colors.red,
          //                                       fontWeight: FontWeight.bold)),
          //                             ),
          //                           ],
          //                         ),
          //                       ]),
          //                 )
          //               ],
          //             )),
          //       ),
          //     );
          //   },
          // );
        }
      }),
    );
  }
}
