// ignore_for_file: unused_local_variable, unnecessary_cast, prefer_const_constructors, unnecessary_null_comparison

import 'dart:convert';

import 'package:dikasir/app/data/models/noMeja_model.dart';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import "package:http/http.dart" as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../../../data/models/penjualan_model.dart';
import '../../../data/models/pesanan_model.dart';
import '../../../data/models/search_model.dart';
import '../../../data/providers/menu_provider.dart';
import '../../../data/providers/pesanan_customer_provider.dart';
import '../../../data/providers/services.dart';

class HomeController extends GetxController with GetTickerProviderStateMixin {
  //TODO: Implement HomeController
  final TextEditingController namaCustomerController = TextEditingController();
  final TextEditingController nominalBayar = TextEditingController();
  final notesMap = <String, String>{}.obs;
  late Pesanan pesananCustomer = Pesanan();
  late AnimationController animationController;
  late AnimationController _controller;
  late TabController tabController; // Tambahkan variabel TabController
  final searchResults = <Datasearch>[].obs;
  // var orderPesanan = <DataPesanan>[].obs;
  final pesananProvider = PesananCustomerProviderProvider().obs;
  final menuProvider = MenuProvider().obs;
  late Penjualan penjualan = Penjualan();
  final searchBar = true.obs;
  final RxBool obscureText = true.obs;
  var cartList = <Datasearch>[].obs;
  var penjualanD = <Data>[].obs;
  var itemQuantities = <String, int>{}.obs;
  var itemQuantitiesOri = <String, int>{}.obs;
  final isLoading = false.obs; // Tambahkan isLoading
  final isCashSelected = true.obs;
  Rx<NoMeja> meja = NoMeja().obs;
  List<String> tables = [];
  final isPolijePaySelected = false.obs;
  final totalHarga = RxString('');
  final namaCustomer = RxString('');
  final namaWaiter = RxString('');
  var idWaiter = RxString('');
  var transaksiResponse = TransaksiResponse().obs;
  var detailTransaction = <DetailTransaksiResponse>[].obs;
  var selectedTable = ''.obs;

  @override
  void onInit() {
    super.onInit();
    _controller = AnimationController(
      vsync: this,
      duration: Duration(seconds: 1),
    );
    animationController = AnimationController(
      duration: Duration(milliseconds: 500), // Sesuaikan durasi animasi
      vsync: this,
    );
    tabController = TabController(length: 3, vsync: this);
    getName();
    getNoMeja();
  }

  @override
  void onReady() {
    super.onReady();
  }

  @override
  void onClose() {
    _controller.dispose();
    tabController.dispose();
    super.onClose();
  }

  Future<void> getNoMeja() async {
    try {
      isLoading(true);
      NoMeja result = await menuProvider.value.getDataNoMeja();
      meja(result);
      tables = result.data!.map((meja) => meja.numberTable.toString()).toList();

      isLoading(false);
    } catch (error) {
      isLoading(false);
      print('Error fetching dataprofile: $error');
    }
  }

  Future<void> getName() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    namaWaiter.value = prefs.getString("name_waiter")!;
    idWaiter.value = prefs.getString("id_waiter")!;
    namaCustomer.value = namaCustomerController.text;
    print(namaCustomer.toString() +
        "aa" +
        idWaiter.toString() +
        "asasa" +
        namaWaiter.toString());
  }

  Future<void> logout() async {
    // Hapus data dari SharedPreferences
    await clearSharedPreferences();
    // Navigasi ke halaman login
    Get.offAllNamed('/login');
  }

  void setLoading(bool value) {
    isLoading.value = value; // Metode untuk mengatur status isLoading
  }

  Future<void> clearSharedPreferences() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    List<String> keys = prefs.getKeys().toList();

    for (String key in keys) {
      if (key != 'tokenfcm') {
        prefs.remove(key);
      }
    }
  }

  void setSelectedTable(String newValue) {
    selectedTable.value = newValue;
  }

  void addMenuToTransaction(Map<String, dynamic> menuData) {
    // Periksa apakah detailTransaction telah diinisialisasi
    if (detailTransaction == null) {
      print("Detail transaction is null.");
      return;
    }

    if (detailTransaction!.any((element) => element.menuId == menuData['id'])) {
      var index = detailTransaction!
          .indexWhere((element) => element.menuId == menuData['id']);
      if (index != -1) {
        var existingDetail = detailTransaction![index];
        if (existingDetail != null) {
          // Pengecekan null
          var updatedQty = existingDetail.qty! + 1;
          var updateAdditionalQty = updatedQty -
              (itemQuantitiesOri[menuData['id']] ?? 0); // Pengecekan null
          var updatedSubTotal = updatedQty * existingDetail.price!;

          detailTransaction![index].qty = updatedQty;
          detailTransaction![index].additional_qty = updateAdditionalQty;
          detailTransaction![index].subTotal = updatedSubTotal;

          itemQuantities[menuData['id']] = updatedQty;
        }
      }
    } else {
      var newDetail = DetailTransaksiResponse(
        id: "", // Set nilai sesuai kebutuhan
        menuId: menuData["id"],
        transactionId: "",
        qty: 1, // Jumlah default bisa diubah sesuai kebutuhan
        subTotal: menuData[
            "price"], // Menggunakan harga menu sebagai sub_total default
        status: "Pending", // Status default, bisa diubah sesuai kebutuhan
        createdAt: null,
        updatedAt: null,
        name: menuData["name"],
        category: menuData["category"],
        price: menuData["price"],
        picture: menuData["picture"],
      );

      detailTransaction!.add(newDetail);
    }

    update();
  }

  void subtractQuantity(Map<String, dynamic> menuData) {
    // Cek apakah nilai itemQuantities untuk menuData["id"] adalah 1

    print(itemQuantities[menuData["id"]]);
    print(itemQuantitiesOri[menuData["id"]]);

    if (itemQuantities[menuData["id"]] == 1) {
      print("Quantity is already 1. Cannot subtract further.");
      return;
    }

    if (itemQuantities[menuData["id"]] == itemQuantitiesOri[menuData["id"]]) {
      print("Quantity is already at original value. Cannot subtract further.");
      return;
    }

    if (detailTransaction!.any((element) => element.menuId == menuData["id"])) {
      // Mengurangkan jumlah

      var index = detailTransaction!
          .indexWhere((element) => element.menuId == menuData['id']);
      if (index != -1) {
        var existingDetail = detailTransaction![index];
        var updatedQty = existingDetail.qty! - 1;
        var updateAdditionalQty = updatedQty - itemQuantitiesOri[index]!;
        var updatedSubTotal = updatedQty * existingDetail.price!;

        // Update nilai pada menuId yang sudah ada
        detailTransaction![index].qty = updatedQty;
        detailTransaction![index].additional_qty = updateAdditionalQty;
        detailTransaction![index].subTotal = updatedSubTotal;

        itemQuantities[menuData['id']] = updatedQty;
      }
    } else {
      print("Item not found in detailTransaction");
    }

    update();
  }

  void extractDetailTransaksi(DataResponse dataPesanan) {
    namaCustomerController.value = TextEditingValue(
      text: "",
    );
    namaCustomer.value = "";
    selectedTable.value = "";
    totalHarga.value = "";
    transaksiResponse.value = TransaksiResponse();
    detailTransaction.clear();
    itemQuantities.clear();

    if (dataPesanan.transaksi != null &&
        dataPesanan.transaksi!.detailTransaction != null) {
      var newDetail = TransaksiResponse(
        id: dataPesanan.transaksi?.id,
        customerName: dataPesanan.transaksi?.customerName,
        tableId: dataPesanan.transaksi?.tableId,
        totalPrice: dataPesanan.transaksi?.totalPrice,
      );

      transaksiResponse.value = newDetail;
      totalHarga.value = transaksiResponse.value.totalPrice.toString();
      selectedTable.value = transaksiResponse.value.tableId.toString();
      namaCustomer.value = transaksiResponse.value.customerName.toString();
      namaCustomerController.value = TextEditingValue(
        text: transaksiResponse.value.customerName.toString(),
      );

      dataPesanan.transaksi!.detailTransaction!.forEach((detailTransaksi) {
        // Map the data to DetailTransaksiResponse model
        var newDetail = DetailTransaksiResponse(
          id: detailTransaksi.id,
          menuId: detailTransaksi.menuId,
          transactionId: detailTransaksi.transactionId,
          qty: detailTransaksi.qty,
          subTotal: detailTransaksi.subTotal,
          status: detailTransaksi.status,
          createdAt: detailTransaksi.createdAt,
          updatedAt: detailTransaksi.updatedAt,
          name: detailTransaksi.name,
          category: "",
          price: detailTransaksi.price,
          picture: detailTransaksi.picture,
        );

        // Menambahkan detail baru ke dalam list detailTransaction
        detailTransaction.add(newDetail);

        itemQuantitiesOri[newDetail.menuId.toString()] =
            int.parse(newDetail.qty.toString());

        itemQuantities[newDetail.menuId.toString()] =
            int.parse(newDetail.qty.toString());
      });
    }

    update();
  }

  Future<void> submitOrder() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    getName();
    print(transaksiResponse.value.id.toString() + "gan");
    setLoading(true); // Menampilkan indikator loading
    if (transaksiResponse.value.id != null) {
      Map<String, dynamic> detailOrderan = {
        "id": transaksiResponse.value.id.toString(),
        "total_price": totalPrice,
        "total_pay": 0,
        "total_return": 0,
        "waiter_id": idWaiter.toString(),
        "customer_name": namaCustomer.toString(),
        "table_id": transaksiResponse.value.tableId.toString(),
        "status": "wait",
        "status_pesanan": "1",
      };

      try {
        final response = await menuProvider.value.postOrder(
          detailOrderan,
          detailTransaction,
        );

        if (response.statusCode == 200) {
          // Proses order berhasil
          Get.snackbar(
            'Berhasil',
            'Pemesanan sudah masuk di pihak kasir',
            colorText: Colors.black,
            duration: Duration(seconds: 2),
            snackPosition: SnackPosition.TOP,
          ); // Reset cart dan quantities atau navigasi ke halaman berikutnya
          cartList.clear();
          itemQuantities.clear();
          notesMap.clear();
        } else {
          // Proses order gagal
          // Get.snackbar("Error", "Failed to submit order: ${response.bodyBytes}");
          Get.snackbar(
            'Peringatan',
            response.body,
            backgroundColor: Colors.red,
            colorText: Colors.white,
            duration: Duration(seconds: 2),
            snackPosition: SnackPosition.TOP,
          );
        }
      } catch (e) {
        print(e.toString());
        // Menangani kesalahan yang mungkin terjadi selama request
        Get.snackbar(
          'Error',
          e.toString(),
          backgroundColor: Colors.red,
          colorText: Colors.white,
          duration: Duration(seconds: 2),
          snackPosition: SnackPosition.TOP,
        );
      } finally {
        setLoading(false); // Menutup indikator loading
      }
    } else {
      Map<String, dynamic> detailOrderan = {
        "id": null,
        "total_price": totalPrice,
        "total_pay": 0,
        "total_return": 0,
        "waiter_id": idWaiter.toString(),
        "customer_name": namaCustomer.toString(),
        "table_id": selectedTable.value,
        "status": "wait",
        "status_pesanan": "1",
      };

      try {
        final response = await menuProvider.value.postOrder(
          detailOrderan,
          detailTransaction,
        );

        if (response.statusCode == 200) {
          // Proses order berhasil
          Get.snackbar(
            'Berhasil',
            'Terimakasih sudah order di aplikasi Dikantin',
            colorText: Colors.black,
            duration: Duration(seconds: 2),
            snackPosition: SnackPosition.TOP,
          ); // Reset cart dan quantities atau navigasi ke halaman berikutnya
          cartList.clear();
          itemQuantities.clear();
          notesMap.clear();
        } else {
          // Proses order gagal
          // Get.snackbar("Error", "Failed to submit order: ${response.bodyBytes}");
          Get.snackbar(
            'Peringatan',
            response.body,
            backgroundColor: Colors.red,
            colorText: Colors.white,
            duration: Duration(seconds: 2),
            snackPosition: SnackPosition.TOP,
          );
        }
      } catch (e) {
        print(e.toString());
        // Menangani kesalahan yang mungkin terjadi selama request
        Get.snackbar(
          'Error',
          e.toString(),
          backgroundColor: Colors.red,
          colorText: Colors.white,
          duration: Duration(seconds: 2),
          snackPosition: SnackPosition.TOP,
        );
      } finally {
        setLoading(false); // Menutup indikator loading
      }
    }
  }

  void clearAllDetailTransactions() {
    print("anunausnas");
    transaksiResponse.value = TransaksiResponse();
    namaCustomerController.value = TextEditingValue(
      text: "",
    );
    itemQuantities.clear();
    itemQuantitiesOri.clear();
    detailTransaction.clear();
    namaCustomer.value = "";
    selectedTable.value = "";
    update();
  }

  void removeDetailTransactionByMenuId(String menuId) {
    itemQuantities.remove(menuId);
    detailTransaction.removeWhere((detail) => detail.menuId == menuId);
    update();
  }

  int get totalPrice {
    int total = 0;
    for (var item in detailTransaction) {
      int itemTotal = item.price! * (itemQuantities[item.menuId] ?? 1);
      total += itemTotal;
    }
    return total;
  }

  int calculateSubtotal(int harga, String menuId) {
    final int price = harga;
    final int subtotal = price * (itemQuantities[menuId] ?? 1);
    return subtotal;
  }
}
