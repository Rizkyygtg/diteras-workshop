import 'package:flutter/material.dart';
import 'package:get/get.dart';

import '../../../data/models/pesanan_model.dart';
import '../../../data/models/search_model.dart';
import '../../../data/providers/menu_provider.dart';
import '../../../data/providers/pesanan_customer_provider.dart';

class SemuaController extends GetxController {
  final menuProvider = MenuProvider().obs;
  // var orderPesanan = <DataPesanan>[].obs;
  final searchResults = <Datasearch>[].obs;
  final isLoading = false.obs;
  final pesananProvider = PesananCustomerProviderProvider().obs;
  late Pesanan pesananCustomer = Pesanan();
  final TextEditingController searchController = TextEditingController();

  @override
  void onInit() {
    super.onInit();
    search('');
    refreshData();
  }

  void setLoading(bool value) {
    isLoading.value = value; // Metode untuk mengatur status isLoading
  }

  Future<void> refreshData() async {
    await search('');
  }

  Future<void> search(String keyword) async {
    try {
      setLoading(true);
      final results = await menuProvider.value.searchSemua(keyword);
      searchResults.assignAll(results.data ?? []);
      print(searchResults);
    } catch (e) {
      print('Error during search: $e');
      searchResults.clear();
    } finally {
      setLoading(
          false); // Set isLoading menjadi false saat pemanggilan API selesai
    }
  }
}
