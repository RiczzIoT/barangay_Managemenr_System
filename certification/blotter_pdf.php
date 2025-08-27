<?php
include '../includes/connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensure ID is an integer

    // SQL query to fetch blotter details from the database
    $sql = "SELECT * FROM blotter_records WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $blotter_no = $row['blotter_no'];
        $filing_date = date('F j, Y', strtotime($row['filing_date']));
        $incident_date = date('F j, Y', strtotime($row['incident_time']));
        $incident_time = date('g:i A', strtotime($row['incident_time']));
        $case_title = $row['case_title'];
        $case_nature = $row['case_nature']; // Civil or Criminal
        $complainant_name = $row['complainant_name'];
        $complainant_address = $row['complainant_address'];
        $respondent_name = $row['respondent_name'];
        $respondent_address = $row['respondent_address'];
        $case_details = $row['case_details'];
        $incident_location = $row['incident_location'];
        $filing_purpose = $row['filing_purpose']; // Purpose of filing

        // Encode variables for JavaScript
        $blotter_no = json_encode($blotter_no);
        $filing_date = json_encode($filing_date);
        $incident_date = json_encode($incident_date);
        $incident_time = json_encode($incident_time);
        $case_title = json_encode($case_title);
        $case_nature = json_encode($case_nature);
        $complainant_name = json_encode($complainant_name);
        $complainant_address = json_encode($complainant_address);
        $respondent_name = json_encode($respondent_name);
        $respondent_address = json_encode($respondent_address);
        $case_details = json_encode($case_details);
        $incident_location = json_encode($incident_location);
        $filing_purpose = json_encode($filing_purpose);

        // PDF Generation Code
        echo "<script src='../js/pdf-lib.min.js'></script>";
        echo "<script src='../js/fontkit.umd.min.js'></script>";
        echo "<script src='../js/FileSaver.js'></script>";
        echo "<script>
            const generatePDF = async () => {
                const { PDFDocument, rgb } = PDFLib;

                const existingPdfBytes = await fetch('blotter.pdf').then(res => res.arrayBuffer());

                const pdfDoc = await PDFDocument.load(existingPdfBytes);
                pdfDoc.registerFontkit(fontkit);

                const fontBytes = await fetch('./Newton-Bold.ttf').then(res => res.arrayBuffer());
                const SanChezFont = await pdfDoc.embedFont(fontBytes);

                const pages = pdfDoc.getPages();
                const firstPage = pages[0];

                // Function to split text into multiple lines based on a max line width
                function splitTextIntoLines(text, maxLineLength) {
                    const words = text.split(' '); // Split text into words
                    let lines = [];
                    let currentLine = '';

                    words.forEach(word => {
                        // Add word to the current line, and check if it exceeds the max length
                        if ((currentLine + word).length > maxLineLength) {
                            lines.push(currentLine.trim()); // Push the line and start a new one
                            currentLine = word + ' ';
                        } else {
                            currentLine += word + ' ';
                        }
                    });

                    lines.push(currentLine.trim()); // Push the last line
                    return lines;
                }

                // Draw blotter number
                firstPage.drawText($blotter_no, {
                    x: 175,
                    y: 568,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                // Draw filing date
                firstPage.drawText($filing_date, {
                    x: 180,
                    y: 541,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                // Draw case title
                firstPage.drawText($case_title, {
                    x: 190,
                    y: 524,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                // Draw checkboxes for Case Nature (Civil or Criminal)
                if ($case_nature === 'Civil') {
                    firstPage.drawText('x', {
                        x: 432, // Position of the checkbox for Civil Case
                        y: 524,
                        size: 12,
                        font: SanChezFont,
                        color: rgb(0, 0, 0),
                    });
                } else if ($case_nature === 'Criminal') {
                    firstPage.drawText('x', {
                        x: 429, // Position of the checkbox for Criminal Case
                        y: 512,
                        size: 12,
                        font: SanChezFont,
                        color: rgb(0, 0, 0),
                    });
                }

                // Draw complainant details
                firstPage.drawText($complainant_name, {
                    x: 159,
                    y: 461,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText($complainant_address, {
                    x: 159,
                    y: 450,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                // Draw respondent details
                firstPage.drawText($respondent_name, {
                    x: 159,
                    y: 415.2,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText($respondent_address, {
                    x: 159,
                    y: 398,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                // Draw case details with line breaks
                const maxLineLength = 115; // Adjust this to fit the width of the PDF
                const caseDetailsLines = splitTextIntoLines($case_details, maxLineLength);

                let yPosition = 370; // Starting y-position for drawing text
                const lineHeight = 12; // Adjust line height for each new line

                caseDetailsLines.forEach(line => {
                    firstPage.drawText(line, {
                        x: 75,
                        y: yPosition,
                        size: 9,
                        font: SanChezFont,
                        color: rgb(0, 0, 0),
                    });
                    yPosition -= lineHeight; // Move y-position up for the next line
                });

                // Draw incident location
                firstPage.drawText($incident_location, {
                    x: 80,
                    y: 265.1,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                // Separate date and time for the incident
                firstPage.drawText($incident_date, {
                    x: 150,
                    y: 225.2,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                firstPage.drawText($incident_time, {
                    x: 440, // Adjust positioning as needed
                    y: 225.2,
                    size: 10,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });

                // Draw checkboxes for Filing Purpose
                if ($filing_purpose === 'Blotter Purpose Only') {
                firstPage.drawText('x', {
                    x: 123, // Position of checkbox for Blotter Purpose Only
                    y: 191,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });
                } else if ($filing_purpose === 'Identification of Respondent') {
                firstPage.drawText('x', {
                    x: 123, // Position of checkbox for Identification of Respondent
                    y: 179.5,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });
                } else if ($filing_purpose === 'Blotter Purpose for Mediation') {
                firstPage.drawText('x', {
                    x: 123, // Position of checkbox for Blotter Purpose for Mediation
                    y: 168,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });
                } else if ($filing_purpose === 'Filing for Police Report') {
                firstPage.drawText('x', {
                    x: 123, // Position of checkbox for Filing for Police Report
                    y: 157,
                    size: 12,
                    font: SanChezFont,
                    color: rgb(0, 0, 0),
                });
            }

                // Save the modified PDF
                const pdfBytes = await pdfDoc.save();
                const blob = new Blob([pdfBytes], { type: 'application/pdf' });
                saveAs(blob, 'blotter.pdf');

                // Redirect to the specified URL
                window.location.href = 'http://localhost/barangay/certification/blotter.php?id=1';
            };

            generatePDF();
        </script>";
    } else {
        echo 'No blotter record found.';
    }
}
?>
