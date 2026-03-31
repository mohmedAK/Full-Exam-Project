import 'package:flutter/material.dart';
import 'package:syncfusion_flutter_pdfviewer/pdfviewer.dart';
import 'package:get/get.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:url_launcher/url_launcher.dart';

class PdfViewerScreen extends StatelessWidget {
  const PdfViewerScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final Map<String, dynamic> args = Get.arguments ?? {};
    final String url = args['url'] ?? '';
    final String title = args['title'] ?? 'PDF Viewer';

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: Text(title, style: GoogleFonts.outfit(fontWeight: FontWeight.bold, color: Colors.black87, fontSize: 18)),
        backgroundColor: Colors.white,
        elevation: 1,
        iconTheme: const IconThemeData(color: Colors.black87),
        leading: IconButton(
          icon: const Icon(Icons.close),
          onPressed: () => Get.back(),
        ),
        actions: [
          if (url.isNotEmpty)
            IconButton(
              icon: const Icon(Icons.download, color: Colors.indigo),
              onPressed: () async {
                final Uri uri = Uri.parse(url);
                if (!await launchUrl(uri, mode: LaunchMode.externalApplication)) {
                  Get.snackbar('Error', 'Could not start download');
                }
              },
            ),
        ],
      ),
      body: url.isNotEmpty
          ? SfPdfViewer.network(
              url,
              canShowScrollHead: false,
              canShowScrollStatus: false,
            )
          : Center(child: Text('Invalid PDF URL', style: GoogleFonts.outfit())),
    );
  }
}
