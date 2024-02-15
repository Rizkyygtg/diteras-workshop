import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../../data/models/pesanan_chef_model.dart';
import '../../../data/models/pesanan_model.dart';
import '../../../data/providers/pesanan_customer_provider.dart';

class KonfimasiPesananController extends GetxController
    with GetTickerProviderStateMixin {
  //TODO: Implement KonfimasiPesananController
  late AnimationController _controller;
  late TabController tabController; // Tambahkan variabel TabController
  final count = 0.obs;
  final isLoading = true.obs; // Define RxBool for loading state
  final pesananProvider = PesananCustomerProviderProvider().obs;
  late PesananChef pesananDikirim = PesananChef();
  late PesananChef pesananDiterima = PesananChef();
  // late Pesanan belumbayar = Pesanan();
  var orderDikirim = <Pesanana>[].obs;
  var orderDiterima = <Pesanana>[].obs;
  // var belumBayar = <DataPesanan>[].obs;
  @override
  void onInit() {
    super.onInit();
    _controller = AnimationController(
      vsync: this,
      duration: Duration(seconds: 1),
    );
    tabController = TabController(length: 2, vsync: this);
    tabController.addListener(_handleTabSelection);

    loadDikirim();
    loadDiterima();
  }

  @override
  void onReady() {
    super.onReady();
  }

  @override
  void onClose() {
    _controller.dispose();
    tabController.dispose(); // Hapus TabController saat controller ditutup

    super.onClose();
  }

  void _handleTabSelection() async {
    // Handle perubahan tab di sini
    switch (tabController.index) {
      case 0:
        loadDikirim();
        break;
      case 1:
        loadDiterima();
        break;
    }
  }

  void startAnimation() {
    _controller.forward();
  }

  Future<void> loadDikirim() async {
    try {
      isLoading(true);
      final result = await pesananProvider.value.dimasak();
      pesananDikirim = result;
      orderDikirim.assignAll(result.data!);
      update(); // Memanggil update() untuk memperbarui widget
      isLoading(false);
    } catch (error) {
      isLoading(false);
      print('Error fetching data: $error');
    }
  }

  Future<void> loadDiterima() async {
    try {
      isLoading(true);
      final result = await pesananProvider.value.selesai();
      pesananDiterima = result;
      orderDiterima.assignAll(result.data!);
      update(); // Memanggil update() untuk memperbarui widget

      isLoading(false);
    } catch (error) {
      isLoading(false);
      print('Error fetching data: $error');
    }
  }

  Future<void> confirmPesanan(
      String kode, String kode_menu, String kode_tr) async {
    try {
      isLoading(true);
      await pesananProvider.value.konfirmChef(kode, kode_menu, kode_tr);
      // Refresh data setelah pembatalan pesanan berhasil
      await loadDikirim();
      await loadDiterima();
      update();

      isLoading(false);
    } catch (error) {
      isLoading(false);
      print('Error saat membatalkan pesanan: $error');
    }
  }
}
