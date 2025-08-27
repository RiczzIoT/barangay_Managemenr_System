<?php
include '../includes/connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT first_name, middle_name, last_name, suffix, birthdate, birthplace, residency_start_date, requestor, issue_date FROM certification WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $first_name = $row['first_name'];
        $middle_name = substr($row['middle_name'], 0, 1) . '.';
        $last_name = $row['last_name'];
        $suffix = $row['suffix'];
        $birthdate = date('F. j, Y', strtotime($row['birthdate']));
        $birthplace = $row['birthplace'];
        $residency_start_date = date('F. j, Y', strtotime($row['residency_start_date']));
        $requestor = $row['requestor'];
        $issue_date = date('F. j, Y', strtotime($row['issue_date']));

        // Calculate 18th birthday
        $eighteenth_birthday = date('M. j, Y', strtotime('+18 years', strtotime($row['birthdate'])));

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

                const existingPdfBytes = await fetch('BARANGAY-RESIDENCY.pdf').then(res => res.arrayBuffer());

                const pdfDoc = await PDFDocument.load(existingPdfBytes);
                pdfDoc.registerFontkit(fontkit);

                const fontBytes = await fetch('./Newton-Bold.ttf').then(res => res.arrayBuffer());

                const SanChezFont = await pdfDoc.embedFont(fontBytes);

                const pages = pdfDoc.getPages();
                const firstPage = pages[0];

                const fullName = '" . $first_name . " " . $middle_name . " " . $last_name . " " . $suffix . "';
                const birthdate = '" . $birthdate . "';
                const eighteenthBirthday = '" . $eighteenth_birthday . "';
                const birthplace = '" . $birthplace . "';
                const requestor = '" . $requestor . "';
                const day = '" . $day . "';
                const month = '" . $month . "';
                const year = '" . $year . "';
                const residencyStartDate = '" . $residency_start_date . "';

                firstPage.drawText(fullName, {
                    x: 340,
                    y: 492,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(birthdate, {
                    x: 240,
                    y: 432,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(birthplace, {
                    x: 234,
                    y: 407,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(eighteenthBirthday, {
                    x: 390,
                    y: 474, // Adjust y coordinate as necessary
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(requestor, {
                    x: 100,
                    y: 341,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(day, {
                    x: 184,
                    y: 298,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(month, {
                    x: 270,
                    y: 298,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText(year, {
                    x: 368,
                    y: 298,
                    size: 14,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                const pdfBytes = await pdfDoc.save();
                console.log('Done creating');

                var file = new File([pdfBytes], 'BARANGAY-RESIDENCY.pdf', {
                    type: 'application/pdf;charset=utf-8',
                });
                saveAs(file);

                // Redirect to the specified URL
                window.location.href = 'http://localhost/barangay/certification/residency.php?id=1';
            };

            generatePDF();
        </script>";
    } else {
        echo "No record found";
    }

    $conn->close();
}
?>
