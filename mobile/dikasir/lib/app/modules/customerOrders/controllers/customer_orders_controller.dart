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

  // int get totalPrice {
  //   int total = 0;
  //   for (var item in cartList) {
  //     int itemTotal = calculatePriceAfterDiscount(item)! *
  //         (itemQuantities[item.menuId] ?? 1);
  //     total += itemTotal;
  //   }
  //   return total;
  // }

  // // Calculate price after discount for each item
  // int? calculatePriceAfterDiscount(DetailTransaksi item) {
  //   // Subtract the discount from the item's price
  //   return item.subTotal;
  // }

  // int get countc => cartList.length;
  // int get count {
  //   return itemQuantities.values.fold(0, (sum, quantity) => sum + quantity);
  // }

  // int calculateSubtotal(int idMenu) {
  //   final int? price = calculatePriceAfterDiscount(findMenuById(idMenu));
  //   final int quantity = itemQuantities[idMenu] ?? 1;
  //   return price! * quantity;
  // }

  // DetailTransaksi findMenuById(int idMenu) {
  //   return cartList.firstWhere((menu) => menu.menuId == idMenu,
  //       orElse: () => DetailTransaksi());
  // }

  // void addQuantity(int idMenu) {
  //   if (itemQuantities.containsKey(idMenu)) {
  //     itemQuantities[idMenu] = (itemQuantities[idMenu] ?? 1) + 1;
  //   } else {
  //     itemQuantities[idMenu] =
  //         1; // Jika item belum ada dalam map, set kuantitas ke 1
  //   }
  //   itemQuantities.refresh(); // Memperbarui UI
  // }

  // void subtractQuantity(int idMenu) {
  //   if (itemQuantities.containsKey(idMenu) && itemQuantities[idMenu]! > 1) {
  //     itemQuantities[idMenu] = (itemQuantities[idMenu] ?? 1) - 1;
  //     itemQuantities.refresh(); // Memperbarui UI
  //   }
  // }

  // DataPesanan? findOrderById(String orderId) {
  //   // Cari pesanan di setiap kategori (proses, dikirim, diterima)
  //   final orderProsesById = orderPesanan
  //       .firstWhereOrNull((element) => element.transaksi?.id == orderId);

  //   if (orderProsesById != null) {
  //     return orderProsesById;
  //   }

  //   return null; // Return null jika pesanan tidak ditemukan
  // }
}
