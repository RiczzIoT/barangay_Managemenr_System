<?php
include '../includes/connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT first_name, middle_name, last_name, suffix, age, business_name, requestor, issue_date FROM certification WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $first_name = $row['first_name'];
        $middle_name = substr($row['middle_name'], 0, 1) . '.';
        $last_name = $row['last_name'];
        $business_name = $row['business_name'];
        $suffix = $row['suffix'];
        $age = $row['age'];
        $requestor = $row['requestor'];
        $issue_date = date('jS \of F, Y', strtotime($row['issue_date']));

        // Split issue date into day, month, and year
        $day = date('j', strtotime($row['issue_date']));
        $month = date('F', strtotime($row['issue_date']));
        $year = date('Y', strtotime($row['issue_date']));

        // PDF Generation Code
        echo "<script src='../js/pdf-lib.min.js'></script>";
        echo "<script src='../js/fontkit.umd.min.js'></script>";
        echo "<script src='../js/FileSaver.js'></script>";
        echo "<script>
            const generatePDF = async () => {
                const { PDFDocument, rgb } = PDFLib;

                const existingPdfBytes = await fetch('BARANGAY-PERMIT.pdf').then(res => res.arrayBuffer());

                const pdfDoc = await PDFDocument.load(existingPdfBytes);
                pdfDoc.registerFontkit(fontkit);

                const fontBytes = await fetch('./Newton-Bold.ttf').then(res => res.arrayBuffer());

                const SanChezFont = await pdfDoc.embedFont(fontBytes);

                const pages = pdfDoc.getPages();
                const firstPage = pages[0];

                const fullName = `${first_name} ${middle_name} ${last_name} ${suffix}`;

                firstPage.drawText(fullName, {
                    x: 310,
                    y: 509,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$day', {
                    x: 183,
                    y: 362,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$month', {
                    x: 255,
                    y: 362,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$business_name', {
                    x: 74,
                    y: 480,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText('$year', {
                    x: 332,
                    y: 362,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                const pdfBytes = await pdfDoc.save();
                console.log('Done creating');

                var file = new File([pdfBytes], 'BARANGAY-PERMIT.pdf', {
                    type: 'application/pdf;charset=utf-8',
                });
                saveAs(file);

                // Redirect to the specified URL
                window.location.href = 'http://localhost/barangay/certification/permit.php?id=1';
            };

            generatePDF();
        </script>";
    } else {
        echo "No record found";
    }

    $conn->close();
}
?>
