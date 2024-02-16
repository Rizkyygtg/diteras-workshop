// ignore_for_file: prefer_const_constructors, sort_child_properties_last

import 'package:dikasir/app/modules/konfimasiPesanan/controllers/konfimasi_pesanan_controller.dart';
import 'package:dikasir/app/modules/utils/formatDate.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:lottie/lottie.dart';
import 'package:shimmer/shimmer.dart';

import '../../data/providers/services.dart';

class WaitingCook extends StatefulWidget {
  const WaitingCook({Key? key}) : super(key: key);

  @override
  State<WaitingCook> createState() => _WaitingCookStateState();
}

class _WaitingCookStateState extends State<WaitingCook> {
  KonfimasiPesananController konfimasiPesananController =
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
        onRefresh: () async => await konfimasiPesananController.loadDikirim(),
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

    final baseColorHex = 0xFFE0E0E0;
    final highlightColorHex = 0xFFC0C0C0;
    final mediaWidth = MediaQuery.of(context).size.width;
    return Container(
      child: Obx(() {
        if (konfimasiPesananController.isLoading.value) {
          return Shimmer.fromColors(
            baseColor: Color(baseColorHex),
            highlightColor: Color(highlightColorHex),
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
        } else if (konfimasiPesananController.pesananDikirim.data?.isEmpty ??
            true) {
          return Container(
              height: mediaHeight * 0.7,
              child: Image(
                image: AssetImage('assets/Load_more_bro.png'),
              ));
        } else {
          // return Container();
          return ListView.builder(
            itemCount: konfimasiPesananController.pesananDikirim.data!.length,
            physics: NeverScrollableScrollPhysics(),
            shrinkWrap: true,
            itemBuilder: (BuildContext context, int index) {
              final orderData =
                  konfimasiPesananController.pesananDikirim.data![index];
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
                                  'No meja : ${orderData.transaksi!.table_id.toString()}  |  ${orderData.transaksi!.customer_name.toString()} ',
                                  style: GoogleFonts.poppins(
                                    textStyle: TextStyle(
                                      fontSize:
                                          textScaleFactor <= 1.15 ? 18 : 12,
                                      color: Colors.black,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.fromLTRB(20, 10, 20, 5),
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
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            orderData.transaksi!.id.toString(),
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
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
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            orderData.transaksi!.tanggal
                                                .toString(),
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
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
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            orderData.transaksi!.jam.toString(),
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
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
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            orderData.transaksi!
                                                .detail_transaction!.length
                                                .toString(),
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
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
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
                                                color: Colors.black,
                                                fontWeight: FontWeight.normal,
                                              ),
                                            ),
                                          ),
                                          Text(
                                            orderData.transaksi!.total_price!
                                                .toRupiah(),
                                            style: GoogleFonts.poppins(
                                              textStyle: TextStyle(
                                                fontSize:
                                                    textScaleFactor <= 1.15
                                                        ? 13
                                                        : 12,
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
                              child: ListView.builder(
                                itemCount: orderData
                                    .transaksi!.detail_transaction!.length,
                                physics: NeverScrollableScrollPhysics(),
                                shrinkWrap: true,
                                itemBuilder: (BuildContext context, int index) {
                                  final orderDataDetail = orderData
                                      .transaksi!.detail_transaction![index];
                                  return Padding(
                                    padding: const EdgeInsets.fromLTRB(
                                        13, 10, 13, 0),
                                    child: Card(
                                      color: Colors.transparent,
                                      elevation: 0,
                                      shape: RoundedRectangleBorder(
                                        borderRadius: BorderRadius.circular(
                                            10.0), // Sesuaikan dengan radius yang diinginkan
                                      ),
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
                                                  // image: AssetImage(
                                                  //     'assets/TefaBakery.jpg'),
                                                  image: NetworkImage(Api
                                                          .gambar +
                                                      orderDataDetail.picture
                                                          .toString()),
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
                                                        overflow: TextOverflow
                                                            .ellipsis,
                                                        orderDataDetail.name ??
                                                            '',
                                                        style: TextStyle(
                                                            fontSize:
                                                                textScaleFactor <=
                                                                        1.15
                                                                    ? 18
                                                                    : 12,
                                                            color: Colors.black,
                                                            fontWeight:
                                                                FontWeight
                                                                    .bold),
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                                Row(
                                                  mainAxisAlignment:
                                                      MainAxisAlignment
                                                          .spaceBetween,
                                                  children: [
                                                    Row(
                                                      children: [
                                                        Text(
                                                            orderDataDetail
                                                                .price!
                                                                .toRupiah(),
                                                            style: GoogleFonts
                                                                .poppins(
                                                              fontSize:
                                                                  textScaleFactor <=
                                                                          1.15
                                                                      ? 13
                                                                      : 12,
                                                              color:
                                                                  Colors.black,
                                                            )),
                                                        SizedBox(
                                                          width: 10,
                                                        ),
                                                        Text("*",
                                                            style: GoogleFonts
                                                                .poppins(
                                                              fontSize:
                                                                  textScaleFactor <=
                                                                          1.15
                                                                      ? 13
                                                                      : 12,
                                                              color:
                                                                  Colors.black,
                                                            )),
                                                        Text(
                                                            orderDataDetail.qty
                                                                .toString(), // Tampilkan kuantitas dari map
                                                            style: GoogleFonts
                                                                .poppins(
                                                              fontSize:
                                                                  textScaleFactor <=
                                                                          1.15
                                                                      ? 13
                                                                      : 12,
                                                            )),
                                                      ],
                                                    ),
                                                    Text(
                                                      orderDataDetail.sub_total!
                                                          .toRupiah(),
                                                      style: TextStyle(
                                                          fontSize:
                                                              textScaleFactor <=
                                                                      1.15
                                                                  ? 13
                                                                  : 12,
                                                          fontWeight:
                                                              FontWeight.w700),
                                                    )
                                                  ],
                                                ),
                                                Row(
                                                  mainAxisAlignment:
                                                      MainAxisAlignment
                                                          .spaceBetween,
                                                  children: [
                                                    orderDataDetail
                                                                .additional_qty !=
                                                            null
                                                        ? Container(
                                                            alignment: Alignment
                                                                .topLeft,
                                                            height:
                                                                mediaHeight *
                                                                    0.06,
                                                            child: Row(
                                                              children: [
                                                                Text(
                                                                  "Tambahan : ",
                                                                  style: TextStyle(
                                                                      fontSize: textScaleFactor <=
                                                                              1.15
                                                                          ? 13
                                                                          : 12,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w800),
                                                                ),
                                                                Text(
                                                                  orderDataDetail
                                                                      .additional_qty
                                                                      .toString(),
                                                                  style: TextStyle(
                                                                      fontSize: textScaleFactor <=
                                                                              1.15
                                                                          ? 13
                                                                          : 12,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w800),
                                                                )
                                                              ],
                                                            ),
                                                          )
                                                        : Container(),
                                                    orderDataDetail.status
                                                                .toString() ==
                                                            "waiting_for_cooking"
                                                        ? Padding(
                                                            padding:
                                                                const EdgeInsets
                                                                    .fromLTRB(
                                                                    20,
                                                                    10,
                                                                    0,
                                                                    10),
                                                            child: Align(
                                                              alignment: Alignment
                                                                  .bottomRight,
                                                              child:
                                                                  ElevatedButton(
                                                                style: ElevatedButton
                                                                    .styleFrom(
                                                                  backgroundColor:
                                                                      Colors
                                                                          .white,
                                                                  primary: Color(
                                                                      0xFFF488D7A), // Warna latar belakang tombol
                                                                  onPrimary: Colors
                                                                      .white, // Warna teks tombol saat di atas latar belakang
                                                                  elevation:
                                                                      0, // Jarak bayangan tombol (0 untuk menghapus bayangan)
                                                                  shape:
                                                                      RoundedRectangleBorder(
                                                                    borderRadius:
                                                                        BorderRadius.circular(
                                                                            8.0), // Sesuaikan dengan radius yang diinginkan
                                                                    side:
                                                                        BorderSide(
                                                                      color: Color(
                                                                          0xFFF488D7A),
                                                                    ), // Warna tepi tombol
                                                                  ), // Menampilkan kursor yang sesuai saat tombol dalam keadaan aktif
                                                                ),
                                                                onPressed:
                                                                    () async {
                                                                  showDialog(
                                                                    context:
                                                                        context,
                                                                    builder:
                                                                        (context) {
                                                                      return AlertDialog(
                                                                        content:
                                                                            Column(
                                                                          mainAxisSize:
                                                                              MainAxisSize.min,
                                                                          children: [
                                                                            SizedBox(height: 20),
                                                                            Center(
                                                                              child: Text(
                                                                                "Apakah anda yakin ?",
                                                                                style: TextStyle(
                                                                                  color: Color(0xff3CA2D9),
                                                                                  fontWeight: FontWeight.bold,
                                                                                  fontSize: textScaleFactor <= 1.15 ? 17 : 14,
                                                                                ),
                                                                              ),
                                                                            ),
                                                                          ],
                                                                        ),
                                                                        actions: <Widget>[
                                                                          Row(
                                                                            mainAxisAlignment:
                                                                                MainAxisAlignment.center,
                                                                            children: [
                                                                              ElevatedButton(
                                                                                child: Text(
                                                                                  'Ya',
                                                                                  style: GoogleFonts.poppins(
                                                                                    textStyle: TextStyle(
                                                                                      fontSize: 12,
                                                                                      color: Colors.white,
                                                                                      fontWeight: FontWeight.bold,
                                                                                    ),
                                                                                  ),
                                                                                ),
                                                                                onPressed: () async {
                                                                                  await konfimasiPesananController.confirmPesanan(
                                                                                    "1",
                                                                                    orderData.transaksi!.detail_transaction![index].menu_id.toString(),
                                                                                    orderData.transaksi!.id.toString(),
                                                                                  );
                                                                                  Get.back();
                                                                                },
                                                                                style: ElevatedButton.styleFrom(
                                                                                  shape: RoundedRectangleBorder(
                                                                                    borderRadius: BorderRadius.circular(10.0),
                                                                                  ),
                                                                                  backgroundColor: Colors.green,
                                                                                ),
                                                                              ),
                                                                              SizedBox(width: 8),
                                                                              ElevatedButton(
                                                                                child: Text(
                                                                                  'Tidak',
                                                                                  style: GoogleFonts.poppins(
                                                                                    textStyle: TextStyle(
                                                                                      fontSize: 12,
                                                                                      color: Colors.white,
                                                                                      fontWeight: FontWeight.bold,
                                                                                    ),
                                                                                  ),
                                                                                ),
                                                                                onPressed: () {
                                                                                  Get.back();
                                                                                },
                                                                                style: ElevatedButton.styleFrom(
                                                                                  shape: RoundedRectangleBorder(
                                                                                    borderRadius: BorderRadius.circular(10.0),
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
                                                                child: Text(
                                                                  "Memasak",
                                                                  style: GoogleFonts
                                                                      .poppins(
                                                                    textStyle:
                                                                        TextStyle(
                                                                      fontSize:
                                                                          14,
                                                                      color: Color(
                                                                          0xFFF488D7A),
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .bold,
                                                                    ),
                                                                  ),
                                                                ),
                                                              ),
                                                            ),
                                                          )
                                                        : Padding(
                                                            padding:
                                                                const EdgeInsets
                                                                    .fromLTRB(
                                                                    20,
                                                                    10,
                                                                    0,
                                                                    10),
                                                            child: Align(
                                                              alignment: Alignment
                                                                  .bottomRight,
                                                              child:
                                                                  ElevatedButton(
                                                                style: ElevatedButton
                                                                    .styleFrom(
                                                                  backgroundColor:
                                                                      Colors
                                                                          .white,
                                                                  primary: Color(
                                                                      0xFFF488D7A), // Warna latar belakang tombol
                                                                  onPrimary: Colors
                                                                      .white, // Warna teks tombol saat di atas latar belakang
                                                                  elevation:
                                                                      0, // Jarak bayangan tombol (0 untuk menghapus bayangan)
                                                                  shape:
                                                                      RoundedRectangleBorder(
                                                                    borderRadius:
                                                                        BorderRadius.circular(
                                                                            8.0), // Sesuaikan dengan radius yang diinginkan
                                                                    side:
                                                                        BorderSide(
                                                                      color: Color.fromARGB(
                                                                          255,
                                                                          188,
                                                                          200,
                                                                          196),
                                                                    ), // Warna tepi tombol
                                                                  ), // Menampilkan kursor yang sesuai saat tombol dalam keadaan aktif
                                                                ),
                                                                onPressed:
                                                                    () async {},
                                                                child: Text(
                                                                  "Memasak",
                                                                  style: GoogleFonts
                                                                      .poppins(
                                                                    textStyle:
                                                                        TextStyle(
                                                                      fontSize:
                                                                          14,
                                                                      color: Color.fromARGB(
                                                                          255,
                                                                          188,
                                                                          200,
                                                                          196),
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .bold,
                                                                    ),
                                                                  ),
                                                                ),
                                                              ),
                                                            ),
                                                          ),
                                                  ],
                                                )
                                              ],
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                  );
                                },
                              )),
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
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Padding(
                                padding:
                                    const EdgeInsets.fromLTRB(20, 10, 10, 10),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      "Note",
                                      style: GoogleFonts.poppins(
                                        textStyle: TextStyle(
                                          fontSize:
                                              textScaleFactor <= 1.15 ? 18 : 12,
                                          color: Colors.black,
                                          fontWeight: FontWeight.bold,
                                        ),
                                      ),
                                    ),
                                    SizedBox(
                                      height: 2,
                                    ),
                                    Text(
                                        "Tekan tombol 'Memasak' untuk melakukan proses memasak")
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    )),
              );
            },
          );
        }
      }),
    );
  }
}
