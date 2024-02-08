import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../../data/models/pesanan_model.dart';

class KonfimasiPesananController extends GetxController
    with GetTickerProviderStateMixin {
  //TODO: Implement KonfimasiPesananController
  late AnimationController _controller;
  late TabController tabController; // Tambahkan variabel TabController
  final count = 0.obs;
  final isLoading = true.obs; // Define RxBool for loading state
  // final pesananProvider = PesananProvider().obs; // Instantiate your provider
  late Pesanan pesananProses = Pesanan();
  // late Pesanan pesananDikirim = Pesanan();
  // late Pesanan pesananDiterima = Pesanan();
  // late Pesanan belumbayar = Pesanan();
  var orderProses = <Pesanan>[].obs;
  var orderDikirim = <Pesanan>[].obs;
  var orderDiterima = <Pesanan>[].obs;
  // var belumBayar = <DataPesanan>[].obs;
  @override
  void onInit() {
    super.onInit();
    _controller = AnimationController(
      vsync: this,
      duration: Duration(seconds: 1),
    );
    tabController = TabController(length: 3, vsync: this);
    tabController.addListener(_handleTabSelection);

    loadProses();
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
        loadProses();
        break;
      case 1:
        loadDikirim();
        break;
      case 2:
        loadDiterima();
        break;
    }
  }

  void startAnimation() {
    _controller.forward();
  }

  Future<void> loadProses() async {
    // try {
    //   isLoading(true);
    //   final result = await pesananProvider.value.proses();
    //   pesananProses = result;
    //   orderProses.assignAll(result.data!);
    //   update(); // Memanggil update() untuk memperbarui widget

    //   isLoading(false);
    // } catch (error) {
    //   isLoading(false);
    //   print('Error fetching data: $error');
    // }
  }

  Future<void> loadDikirim() async {
    // try {
    //   isLoading(true);
    //   final result = await pesananProvider.value.dikirim();
    //   pesananDikirim = result;
    //   orderDikirim.assignAll(result.data!);
    //   update(); // Memanggil update() untuk memperbarui widget
    //   isLoading(false);
    // } catch (error) {
    //   isLoading(false);
    //   print('Error fetching data: $error');
    // }
  }

  Future<void> loadDiterima() async {
    // try {
    //   isLoading(true);
    //   final result = await pesananProvider.value.diterima();
    //   pesananDiterima = result;
    //   orderDiterima.assignAll(result.data!);
    //   update(); // Memanggil update() untuk memperbarui widget

    //   isLoading(false);
    // } catch (error) {
    //   isLoading(false);
    //   print('Error fetching data: $error');
    // }
  }
}
