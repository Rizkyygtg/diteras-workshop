import 'package:dikasir/app/data/providers/pesanan_customer_provider.dart';
import 'package:get/get.dart';

import '../../../data/models/pesanan_model.dart';
import '../../../data/models/search_model.dart';

class CustomerOrdersController extends GetxController {
  //TODO: Implement CustomerOrdersController

  final isLoading = true.obs;
  late Pesanan pesananCustomer = Pesanan();
  final pesananProvider = PesananCustomerProviderProvider().obs;
  final searchResults = <Datasearch>[].obs;
  var orderPesanan = <Pesanan>[].obs;
  // var orderProses = <DataPesanan>[].obs;
  // var cartList = <DetailTransaksi>[].obs;
  var itemQuantities = <int, int>{}.obs;

  @override
  void onInit() {
    super.onInit();
    loadProsesCustomer();
  }

  @override
  void onReady() {
    super.onReady();
  }

  @override
  void onClose() {}

  Future<void> refreshData() async {
    await loadProsesCustomer();
  }

  Future<void> loadProsesCustomer() async {
    try {
      isLoading(true);
      final result = await pesananProvider.value.proses();
      pesananCustomer = result;
      // if (pesananCustomer.data != null) {
      //   orderPesanan.assignAll(pesananCustomer.data!);
      //   // extractDetailTransaksi();
      // }
    } catch (error) {
      print('Error fetching data: $error');
    } finally {
      isLoading(false);
    }
  }
}
