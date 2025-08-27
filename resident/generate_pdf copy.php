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
        //$birthdate = date('jS \of F Y', strtotime($row['birthdate']));
        $street = strtoupper($row['street']);
        $address = strtoupper($row['house_number'] . ' ' . $row['street'] . ', ' . $row['subdivision']);
        $zone_no = strtoupper($row['zone_no']);
        $qr_code = $row['qr_code'];

        // PDF Generation Code
        echo "<script src='../js/pdf-lib.min.js'></script>";
        echo "<script src='../js/fontkit.umd.min.js'></script>";
        echo "<script src='../js/FileSaver.js'></script>";
        echo "<script>
            const generatePDF = async () => {
                const { PDFDocument, rgb } = PDFLib;

                const existingPdfBytes = await fetch('Card_ID.pdf').then(res => res.arrayBuffer());

                const pdfDoc = await PDFDocument.load(existingPdfBytes);
                pdfDoc.registerFontkit(fontkit);

                const fontBytes = await fetch('./WorkSans-Bold.ttf').then(res => res.arrayBuffer());

                const SanChezFont = await pdfDoc.embedFont(fontBytes);

                const pages = pdfDoc.getPages();
                const firstPage = pages[0];

                firstPage.drawText('$first_name $middle_name $last_name $suffix', {
                    x: 146,
                    y: 630,
                    size: 55,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$birthdate', {
                    x: 733,
                    y: 330,
                    size: 25,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$id_number', {
                    x: 1620,
                    y: 472,
                    size: 23,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$street', {
                    x: 733,
                    y: 230,
                    size: 25,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$address', {
                    x: 146,
                    y: 485,
                    size: 50,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$zone_no', {
                    x: 1030,
                    y: 330,
                    size: 25,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                const qrImageBytes = await fetch('$qr_code').then(res => res.arrayBuffer());
                const qrImage = await pdfDoc.embedPng(qrImageBytes);
                firstPage.drawImage(qrImage, {
                    x: 1480,
                    y: 47,
                    width: 390,
                    height: 390,
                });

                const pdfBytes = await pdfDoc.save();
                console.log('Done creating');

                var file = new File([pdfBytes], 'Card_ID.pdf', {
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
