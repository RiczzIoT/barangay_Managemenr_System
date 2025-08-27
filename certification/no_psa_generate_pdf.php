<?php
include '../includes/connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT first_name, middle_name, last_name, suffix, birthdate, birthplace, residency_start_date, requestor, issue_date, street, barangay, mothers_name, fathers_name, legal_age_date FROM certification WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $first_name = $row['first_name'];
        $middle_name = substr($row['middle_name'], 0, 1) . '.';
        $last_name = $row['last_name'];
        $suffix = $row['suffix'];
        $birthdate = date('F j, Y', strtotime($row['birthdate']));
        $birthplace = $row['birthplace'];
        $residency_start_date = date('F j, Y', strtotime($row['residency_start_date']));
        $requestor = $row['requestor'];
        $issue_date = date('F j, Y', strtotime($row['issue_date']));
        $street = $row['street'];
        $barangay = $row['barangay'];
        $address = $street . ', ' . $barangay;
        $mothers_name = $row['mothers_name'];
        $fathers_name = $row['fathers_name'];

        // Split issue date into day, month, and year
        $day = date('j', strtotime($row['issue_date']));
        $month = date('F', strtotime($row['issue_date']));
        $year = date('Y', strtotime($row['issue_date']));

        // Embed PHP variables into JavaScript
        echo "<script src='../js/pdf-lib.min.js'></script>";
        echo "<script src='../js/fontkit.umd.min.js'></script>";
        echo "<script src='../js/FileSaver.js'></script>";
        echo "<script>
            const generatePDF = async () => {
                const { PDFDocument, rgb } = PDFLib;

                const existingPdfBytes = await fetch('BARANGAY-CERTIFICATE-NO-PSA.pdf').then(res => res.arrayBuffer());

                const pdfDoc = await PDFDocument.load(existingPdfBytes);
                pdfDoc.registerFontkit(fontkit);

                const fontBytes = await fetch('./Newton-Bold.ttf').then(res => res.arrayBuffer());

                const SanChezFont = await pdfDoc.embedFont(fontBytes);

                const pages = pdfDoc.getPages();
                const firstPage = pages[0];

                const fullName = '{$first_name} {$middle_name} {$last_name} {$suffix}';
                const address = '{$address}';
                const birthdate = '{$birthdate}';
                const birthplace = '{$birthplace}';
                const mothers_name = '{$mothers_name}';
                const fathers_name = '{$fathers_name}';
                const day = '{$day}';
                const month = '{$month}';
                const year = '{$year}';

                firstPage.drawText(fullName, {
                    x: 335,
                    y: 493,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(address, {
                    x: 335,
                    y: 470.4,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(birthdate, {
                    x: 335,
                    y: 448,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(birthplace, {
                    x: 335,
                    y: 426,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(mothers_name, {
                    x: 335,
                    y: 403,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(fathers_name, {
                    x: 335,
                    y: 381,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(day, {
                    x: 278,
                    y: 337,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(month, {
                    x: 350,
                    y: 337,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(year, {
                    x: 428,
                    y: 337,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                const pdfBytes = await pdfDoc.save();
                console.log('Done creating');

                var file = new File([pdfBytes], 'BARANGAY-CERTIFICATE-NO-PSA.pdf', {
                    type: 'application/pdf;charset=utf-8',
                });
                saveAs(file);

                // Redirect to the specified URL
                window.location.href = 'http://localhost/barangay/certification/no_psa.php?id=1';
            };

            generatePDF();
        </script>";
    } else {
        echo "No record found";
    }

    $conn->close();
}
?>
