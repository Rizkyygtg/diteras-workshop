import 'package:get/get.dart';

import '../controllers/konfimasi_pesanan_controller.dart';

class KonfimasiPesananBinding extends Bindings {
  @override
  void dependencies() {
    Get.lazyPut<KonfimasiPesananController>(
      () => KonfimasiPesananController(),
    );
  }
}
