// ignore_for_file: unused_local_variable

import 'dart:convert';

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
  var orderPesanan = <DataPesanan>[].obs;
  final pesananProvider = PesananCustomerProviderProvider().obs;
  final menuProvider = MenuProvider().obs;
  late Penjualan penjualan = Penjualan();
  final searchBar = true.obs;
  final RxBool obscureText = true.obs;
  var cartList = <Datasearch>[].obs;
  var penjualanD = <Data>[].obs;
  var itemQuantities = <String, int>{}.obs;
  final isLoading = false.obs; // Tambahkan isLoading
  final isCashSelected = true.obs;
  final isPolijePaySelected = false.obs;
  var id = RxString('');

  int get totalPrice {
    int total = 0;
    for (var item in cartList) {
      int itemTotal = item.harga! * (itemQuantities[item.idMenu] ?? 1);
      total += itemTotal;
    }
    return total;
  }

  int get countc => cartList.length;
  int get count {
    int totalQuantity =
        itemQuantities.values.fold(0, (sum, quantity) => sum + quantity);
    return cartList?.length ?? totalQuantity;
  }

  int calculateSubtotal(int harga, String idMenu) {
    final int price = harga;
    final int quantity = itemQuantities[idMenu] ?? 1;
    return price * quantity;
  }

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
    tabController = TabController(length: 2, vsync: this);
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

  String getNoteForMenu(int idMenu) {
    return notesMap[idMenu] ?? '';
  }

  void clearNoteForMenu(String idMenu) {
    notesMap.remove(idMenu);
  }

  void addToCart(Datasearch item) {
    String idMenu = item.idMenu!;

    int? initialQuantity = item.penjualanHariIni;
    print("anu");
    print(initialQuantity);

    if (initialQuantity != null) {
      if (cartList.any((element) => element.idMenu == item.idMenu)) {
        // Menu sudah ada di dalam pesanan, tambahkan quantity
        addQuantity(item.idMenu!);
      } else {
        // Menu belum ada di dalam pesanan, tambahkan menu ke pesanan
        cartList.add(item);
        itemQuantities[item.idMenu!] = initialQuantity!;
      }
    } else {
      if (!cartList.any((element) => element.idMenu == item.idMenu)) {
        cartList.add(item);
        print(item.harga.toString());
        itemQuantities[item.idMenu!] = 1;
      } else {
        addQuantity(item.idMenu!);
      }
    }

    itemQuantities.refresh();
    notesMap.refresh();
  }

  void removeFromCart(Datasearch item) {
    String idMenu = item.idMenu!!;
    clearNoteForMenu(idMenu);
    cartList.removeWhere((element) => element.idMenu == item.idMenu);
    itemQuantities.remove(item.idMenu); // Ini akan menghapus kuantitas dari map
    itemQuantities.refresh();
    notesMap.refresh();
// Memperbarui observers agar jumlah total kuantitas diperbarui di UI
    update(); // Memanggil update untuk memicu pembaruan UI pada widget yang terkait
  }

  void startAnimation() {
    _controller.forward();
  }

  void onTrue() {
    searchBar.value = true;
  }

  void onFalse() {
    searchBar.value = false;
  }

  void addQuantity(String idMenu) {
    if (itemQuantities.containsKey(idMenu)) {
      itemQuantities[idMenu] = (itemQuantities[idMenu] ?? 1) + 1;
    } else {
      itemQuantities[idMenu] =
          1; // Jika item belum ada dalam map, set kuantitas ke 1
    }
    itemQuantities.refresh(); // Memperbarui UI
  }

  void subtractQuantity(String idMenu) {
    if (itemQuantities.containsKey(idMenu) && itemQuantities[idMenu]! > 1) {
      itemQuantities[idMenu] = (itemQuantities[idMenu] ?? 1) - 1;
      itemQuantities.refresh(); // Memperbarui UI
    }
  }

  void setCartList(List<Datasearch> updatedCartList) {
    cartList.assignAll(updatedCartList);
  }

  void setLoading(bool value) {
    isLoading.value = value; // Metode untuk mengatur status isLoading
  }

  Datasearch findMenuById(String idMenu) {
    return cartList.firstWhere((menu) => menu.idMenu == idMenu,
        orElse: () => Datasearch());
  }

  Future<void> ngapek() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    String? id_customer = prefs.getString('id_customer');

    final response = await http.post(
      Uri.parse(Api.getToken),
      body: {
        'id_customer': id_customer, // Ganti dengan informasi unik dari pengguna
      },
    );

    if (response.statusCode == 200) {
      // Berhasil membatalkan pesanan
      final jsonResponse = jsonDecode(response.body);

      final newToken = jsonResponse['data']['token'];
      print(newToken);
    } else {
      // Gagal membatalkan pesanan
      print('Gagal ambil data. Status code: ${response.statusCode}');
      throw Exception('Gagal ambil data');
    }
  }

  void extractDetailTransaksi(DataPesanan dataPesanan) {
    // Clear the existing list
    cartList.clear();

    if (dataPesanan.transaksi != null &&
        dataPesanan.transaksi!.detailTransaction != null) {
      dataPesanan.transaksi!.detailTransaction!.forEach((detailTransaksi) {
        // Map the data to Datasearch model and add to cartList
        final Datasearch result = Datasearch(
            id: dataPesanan.transaksi!.id,
            idMenu: detailTransaksi.menu!.id,
            nama: detailTransaksi.menu?.name,
            harga: detailTransaksi.menu?.price,
            foto: detailTransaksi.menu?.picture,
            statusStok: detailTransaksi.menu?.status,
            kategori: detailTransaksi.menu?.category,
            penjualanHariIni: detailTransaksi.qTY,
            jumlahSubtotal: dataPesanan.transaksi!.totalPay.toString(),
            createdAt: null,
            updatedAt: null,
            namaCustomer: dataPesanan.transaksi!.customerName.toString());
        id.value = result.id.toString();
        namaCustomerController.text = result.namaCustomer!.toString();
        cartList.add(result);
      });
    }

    update();
  }

  Future<void> logout() async {
    // Hapus data dari SharedPreferences
    await clearSharedPreferences();
    // Navigasi ke halaman login
    Get.offAllNamed('/login');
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

  Future<void> submitOrder() async {
    setLoading(true); // Menampilkan indikator loading
    if (id.value != "") {
      Map<String, dynamic> detailOrderan = {
        "id": id.value,
        "total_price": totalPrice,
        "total_pay": totalPrice,
        "total_return": 0,
        "customer_name": namaCustomerController.text,
        "table_id": "1395cc21-c7d9-4ecf-8642-fe65d6508006",
        "status": "wait"
      };

      try {
        final response = await menuProvider.value
            .postOrder(cartList, detailOrderan, itemQuantities, id.value);

        if (response.statusCode == 200) {
          // Proses order berhasil
          Get.snackbar(
            'Berhasil',
            'Terimakasih sudah order di aplikasi Dikantin',
            colorText: Colors.white,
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
        "customer_name": namaCustomerController.text,
        "table_id": "1395cc21-c7d9-4ecf-8642-fe65d6508006",
        "status": "wait"
      };

      try {
        final response = await menuProvider.value
            .postOrder(cartList, detailOrderan, itemQuantities, null);

        if (response.statusCode == 200) {
          // Proses order berhasil
          Get.snackbar(
            'Berhasil',
            'Terimakasih sudah order di aplikasi Dikantin',
            colorText: Colors.white,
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
}
