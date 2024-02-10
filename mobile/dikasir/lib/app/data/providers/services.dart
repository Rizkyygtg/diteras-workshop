class Api {
  static const koneksi = "http://192.168.0.108:8000/api/v1";
  static const gambar = "http://192.168.0.108:8000/";
  static const signIn = "$koneksi/validate/loginWaiter";
  static const getToken = "$koneksi/validate/getTokenCustomer";
  static const getTokenKurir = "$koneksi/validate/getTokenKurir";
  // static const updateProfile = "$koneksi/validate/customerAccount";
  // static const getProfile = '$koneksi/validate/profileShow';
  // static const getProfilekurir = '$koneksi/validate/kurirShow';
  // static const updateFoto = '$koneksi/validate/imageProfile';
  static const updateFotoKurir = '$koneksi/validate/kurirProfile';
  static const semua = "$koneksi/menu/productAll/";
  static const makanan = "$koneksi/menu/food/";
  static const minuman = "$koneksi/menu/drink/";
  static const noMeja = "$koneksi/noMeja";
  static const pesananProses = "$koneksi/transaction/getTransaction";
  static const pesananMemasak = "$koneksi/transaction/getWaitingCooking";
  static const pesananSelesai = "$koneksi/transaction/getCook";
  static const konfirmPesanan = "$koneksi/transaction/confirmToCookAndServed";
  static const transaksi = "$koneksi/transaction";
}
