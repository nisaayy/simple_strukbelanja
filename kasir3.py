menu = {
    "nasi goreng": 15000,
    "mie goreng": 15000,
    "bubur ayam": 10000,
    "air mineral": 5000,
    "es kopi    ": 7000,
    "es teh     ": 5000
}

#metode_pembayaran = {
 #  "Transfer Bank",
  # "Virtual Account",
   #"Cash",
   #"Debit Card",
#}

print("================= Daftar Menu cafe Gemazz ===================")
for i in menu:
 print("Daftar Menu : ",i,"\t Harga : ",menu[i])
print("pembelian diatas Rp.100.000,- mendapatkan diskon 12%")
print("pembayaran only cash yaa..")
print("==============================================")
beli = input("Pilih Menu : ")
jumlah = int(input("Jumlah Pesenan : "))
pembeli = input("Nama Pembeli : ")
bayar = jumlah * menu[beli]

if bayar > 100000:
    diskon = bayar * 12/100
    total = bayar - diskon
else:
    total = bayar


print("===================== DETAIL PEMBAYARAN ======================")
print("Menu yang dipesan        : " , beli)
print("Nama Pembeli             : " , pembeli)
print("Jumlah yang dipesan      : " , jumlah)
print("Total Biaya              : " , bayar)
print("total diskon             : " , diskon)
print("Total yang harus dibayar : " , total)
tunai = int(input("jumlah uang              : "))
kembali = tunai - total
print("jumlah uang              : " , tunai)
print("kembalian                : " , kembali)
print("terimakasih sudah berkunjung, semoga harimu menyenangkan")