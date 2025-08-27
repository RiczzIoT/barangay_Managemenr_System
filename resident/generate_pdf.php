<?php
include '../includes/connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM residents WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id_number = strtoupper($row['id_number']);
        $first_name = strtoupper($row['first_name']);
        $middle_name = strtoupper($row['middle_name']);
        $last_name = strtoupper($row['last_name']);
        $suffix = strtoupper($row['suffix']);
        $birthdate = date('j F Y', strtotime($row['birthdate']));
        $street = strtoupper($row['street']);
        $address = strtoupper($row['house_number'] . ' ' . $row['street'] . ', ' . $row['subdivision']);
        $zone_no = strtoupper($row['zone_no']);
        $qr_code = $row['qr_code'];

        // Combine the name parts
        $full_name = "$first_name $middle_name $last_name $suffix";

        // PDF Generation Code
        echo "<script src='../js/pdf-lib.min.js'></script>";
        echo "<script src='../js/fontkit.umd.min.js'></script>";
        echo "<script src='../js/FileSaver.js'></script>";
        echo "<script>
            const generatePDF = async () => {
                const { PDFDocument, rgb } = PDFLib;

                // Load the PDF file
                const existingPdfBytes = await fetch('Card_ID.pdf').then(res => res.arrayBuffer());

                const pdfDoc = await PDFDocument.load(existingPdfBytes);
                pdfDoc.registerFontkit(fontkit);

                // Load the font
                const fontBytes = await fetch('./WorkSans-Bold.ttf').then(res => res.arrayBuffer());
                const SanChezFont = await pdfDoc.embedFont(fontBytes);

                // Get the first page of the PDF
                const pages = pdfDoc.getPages();
                const firstPage = pages[0];

                // Define text size and colors
                const textSize = 7;
                const textColor = rgb(0, 0, 0); // Black text
                const outlineColor = rgb(1, 1, 1); // White outline

                // Function to draw text with outline
                const drawWithOutline = (text, x, y, size, font, mainColor, outlineColor) => {
                    // Simulate outline by drawing the text slightly offset in multiple directions
                    firstPage.drawText(text, { x: x - 0.5, y: y, size: size, font: font, color: outlineColor });
                    firstPage.drawText(text, { x: x + 0.5, y: y, size: size, font: font, color: outlineColor });
                    firstPage.drawText(text, { x: x, y: y - 0.5, size: size, font: font, color: outlineColor });
                    firstPage.drawText(text, { x: x, y: y + 0.5, size: size, font: font, color: outlineColor });

                    // Draw the main black text at the original position
                    firstPage.drawText(text, { x: x, y: y, size: size, font: font, color: mainColor });
                };

                // Use the function for Full Name
                drawWithOutline('$full_name', 13, 107, textSize, SanChezFont, textColor, outlineColor);

                // Add other text fields with outline
                drawWithOutline('$birthdate', 61, 50, 5, SanChezFont, textColor, outlineColor);
                drawWithOutline('$id_number', 195, 59, 4, SanChezFont, textColor, outlineColor);
                drawWithOutline('$street', 61, 37, 5, SanChezFont, textColor, outlineColor);
                drawWithOutline('$address', 13, 87, 8, SanChezFont, textColor, outlineColor);
                drawWithOutline('$zone_no', 61, 26, 5, SanChezFont, textColor, outlineColor);

                // Embed QR code image
                const qrImageBytes = await fetch('$qr_code').then(res => res.arrayBuffer());
                const qrImage = await pdfDoc.embedPng(qrImageBytes);
                firstPage.drawImage(qrImage, {
                    x: 190,
                    y: 3,
                    width: 50,
                    height: 50,
                });

                // Save the modified PDF
                const pdfBytes = await pdfDoc.save();
                console.log('Done creating');

                // Use the resident's name for the PDF file name
                var file = new File([pdfBytes], '$full_name.pdf', {
                    type: 'application/pdf;charset=utf-8',
                });
                saveAs(file);

                // Redirect to the specified URL
                window.location.href = 'http://localhost/barangay/resident/index.php?id=1';
            };

            generatePDF();
        </script>";
    } else {
        echo "No record found";
    }

    $conn->close();
}
?>
