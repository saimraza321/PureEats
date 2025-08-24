
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';


class PaymentMethod extends StatefulWidget {
  const PaymentMethod({Key? key}) : super(key: key);

  @override
  _PaymentMethodState createState() => _PaymentMethodState();
}

class _PaymentMethodState extends State<PaymentMethod> {
  int selectedOption = 0;
  double totalAmount = 0.0;

  final List<String> paymentOptions = [
    "Pay with UPI",
    "Pay with Net Banking",
    "EMI",
    "Pay on delivery",
  ];

  final TextEditingController cardNumberController = TextEditingController();
  final TextEditingController expiryDateController = TextEditingController();
  final TextEditingController cvvController = TextEditingController();

  @override
  // void initState() {
  //   super.initState();
  //   _fetchCartItems();
  // }

  // _fetchCartItems() async {
  //   // SharedPreferences prefs = await SharedPreferences.getInstance();
  //   // int userId = prefs.getInt('user_id') ?? 0;

  //   if (userId != 0) {
  //     final url = Uri.parse('http://127.0.0.1:8000/api/cartitem/$userId');
  //     final response = await http.get(url);

  //     if (response.statusCode == 200) {
  //       var data = json.decode(response.body);
  //       if (data['status'] == true) {
  //         double total = 0.0;
  //         for (var item in data['cart']) {
  //           double price =
  //               double.tryParse(item['product']['discounted_price']) ?? 0.0;
  //           int quantity = item['quantity'];
  //           total += price * quantity;
  //         }

  //         if (mounted) {
  //           setState(() {
  //             totalAmount = total;
  //           });
  //         }
  //       }
  //     } else {
  //       print("Failed to load cart items");
  //     }
  //   }
  // }

  // Future<void> _makePayment() async {
  //   SharedPreferences prefs = await SharedPreferences.getInstance();
  //   int userId = prefs.getInt('user_id') ?? 0;

  //   if (userId == 0) {
  //     ScaffoldMessenger.of(context).showSnackBar(
  //       SnackBar(content: Text("User ID not found")),
  //     );
  //     return;
  //   }

  //   final cardNumber = cardNumberController.text.trim();
  //   final expiry = expiryDateController.text.trim();
  //   final cvv = cvvController.text.trim();
  //   final paymentMethod = paymentOptions[selectedOption];

  //   if (cardNumber.isEmpty || expiry.isEmpty || cvv.isEmpty) {
  //     ScaffoldMessenger.of(context).showSnackBar(
  //       SnackBar(content: Text("Please fill in all card details")),
  //     );
  //     return;
  //   }

  //   final url = Uri.parse('http://127.0.0.1:8000/api/create-order');
  //   final headers = {'Content-Type': 'application/json'};
  //   final body = jsonEncode({
  //     "user_id": userId,
  //     "card_number": cardNumber,
  //     "expiry_date": expiry,
  //     "payment_method": paymentMethod,
  //     "cvv": cvv,
  //     "total_amount_paid": totalAmount + 3.0,
  //   });

  //   try {
  //     final response = await http.post(url, headers: headers, body: body);

  //     if (response.statusCode == 200 || response.statusCode == 201) {
  //       ScaffoldMessenger.of(context).showSnackBar(
  //         SnackBar(content: Text("Payment successful!")),
  //       );
  //     } else {
  //       ScaffoldMessenger.of(context).showSnackBar(
  //         SnackBar(content: Text("Payment failed: ${response.body}")),
  //       );
  //     }
  //   } catch (e) {
  //     ScaffoldMessenger.of(context).showSnackBar(
  //       SnackBar(content: Text("Error: $e")),
  //     );
  //   }
  // }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        elevation: 0,
        backgroundColor: Colors.white,
        iconTheme: const IconThemeData(color: Colors.black),
        title: const Text(
          'Choose your payment method.',
          style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
        ),
        centerTitle: true,
      ),
      body: Padding(
        padding: const EdgeInsets.all(14),
        child: SingleChildScrollView(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: const [
                  Text(
                    'Credit and Debit cards',
                    style: TextStyle(
                      fontWeight: FontWeight.bold,
                      color: Colors.black,
                      fontSize: 18,
                    ),
                  ),
                  Text(
                    '+Add Card',
                    style: TextStyle(
                      color: Color(0xFFA859F1),
                      fontWeight: FontWeight.w500,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),

              const Text('Card number', style: TextStyle(color: Colors.black)),
              const SizedBox(height: 6),
              TextField(
                controller: cardNumberController,
                decoration: InputDecoration(
                  hintText: '1234 - 5678 - 9012 - 3456',
                  hintStyle: const TextStyle(color: Color(0xFFCFC9D1)),
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(10),
                  ),
                ),
              ),
              const SizedBox(height: 12),

              Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text('Expires', style: TextStyle(color: Colors.black)),
                        const SizedBox(height: 6),
                        TextField(
                          controller: expiryDateController,
                          decoration: InputDecoration(
                            hintText: 'MM/YY',
                            hintStyle: const TextStyle(color: Color(0xFFCFC9D1)),
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(10),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text('CVV', style: TextStyle(color: Colors.black)),
                        const SizedBox(height: 6),
                        TextField(
                          controller: cvvController,
                          decoration: InputDecoration(
                            hintText: '123',
                            hintStyle: const TextStyle(color: Color(0xFFCFC9D1)),
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(10),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 20),

              const Text(
                'More ways to pay',
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  color: Colors.black,
                  fontSize: 18,
                ),
              ),
              const SizedBox(height: 8),
              Column(
                children: List.generate(paymentOptions.length, (index) {
                  return Padding(
                    padding: const EdgeInsets.symmetric(vertical: 2),
                    child: RadioListTile(
                      value: index,
                      groupValue: selectedOption,
                      onChanged: (val) {
                        setState(() {
                          selectedOption = index;
                        });
                      },
                      activeColor: const Color(0xFF903CF3),
                      title: Text(
                        paymentOptions[index],
                        style: const TextStyle(
                          color: Colors.black,
                          fontSize: 16,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                      controlAffinity: ListTileControlAffinity.leading,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(8),
                      ),
                      contentPadding: EdgeInsets.zero,
                    ),
                  );
                }),
              ),
              const SizedBox(height: 20),


              ElevatedButton(
                onPressed: AboutDialog.adaptive,
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF8C3AF4),
                  minimumSize: const Size.fromHeight(50),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                child: const Text(
                  "Donate Now",
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    color: Colors.white,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}