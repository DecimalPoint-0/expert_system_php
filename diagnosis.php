<?php
include 'config.php';

// Fetch all symptoms from database
$sql = "SELECT DISTINCT symptoms FROM diseases";
$result = $conn->query($sql);

$symptomOptions = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $symptomList = explode(",", $row['symptoms']);
        foreach ($symptomList as $s) {
            $s = trim($s);
            if (!in_array($s, $symptomOptions)) {
                $symptomOptions[] = $s;
            }
        }
    }
}
sort($symptomOptions);

// Handle diagnosis
$diagnosis = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['symptoms'])) {
    $selectedSymptoms = $_POST['symptoms'];

    $placeholders = implode(" OR ", array_fill(0, count($selectedSymptoms), "symptoms LIKE ?"));
    $stmt = $conn->prepare("SELECT * FROM diseases WHERE $placeholders");

    $types = str_repeat("s", count($selectedSymptoms));
    $params = [];
    foreach ($selectedSymptoms as $symptom) {
        $params[] = "%" . $symptom . "%";
    }

    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
    $diagnosis .= "<h3 class='text-green-700 font-bold mb-4'>Possible Conditions</h3>";
    while ($row = $result->fetch_assoc()) {
        $diagnosis .= "
            <div class='bg-green-50 border border-green-200 rounded-xl p-6 mb-6 shadow-sm'>
                <h4 class='text-2xl font-bold text-green-800 mb-2'>{$row['disease_name']}</h4>
                <p class='text-sm text-gray-500 mb-4'>Category: <span class='font-medium text-gray-700'>{$row['category']}</span></p>
                
                <div class='space-y-2 text-gray-700'>
                    <p><strong>Causes:</strong> {$row['causes']}</p>
                    <p><strong>Symptoms:</strong> {$row['symptoms']}</p>
                    <p><strong>Severity:</strong> 
                        <span class='px-2 py-1 rounded text-white " . 
                            ($row['severity'] == 'High' ? 'bg-red-600' : ($row['severity'] == 'Moderate' ? 'bg-yellow-500' : 'bg-green-600')) . 
                        "'>{$row['severity']}</span>
                    </p>
                </div>

                <div class='mt-4 grid md:grid-cols-2 gap-4 text-gray-700'>
                    <div class='bg-white p-4 rounded-lg border'>
                        <h5 class='font-semibold text-blue-700 mb-2'>🛡 Prevention</h5>
                        <p>{$row['prevention']}</p>
                    </div>
                    <div class='bg-white p-4 rounded-lg border'>
                        <h5 class='font-semibold text-blue-700 mb-2'>💊 Treatment</h5>
                        <p>{$row['treatment']}</p>
                    </div>
                </div>

                <div class='mt-4 bg-red-50 border border-red-200 rounded-lg p-4'>
                    <h5 class='font-semibold text-red-700 mb-2'>⛑ First Aid Recommendation</h5>
                    <p>{$row['first_aid']}</p>
                </div>
            </div>
        ";
    }
} else {
    $diagnosis = "<p class='text-red-600 font-medium'>No exact match found. Please consult a doctor for further assistance.</p>";
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Health Diagnosis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-4xl">
            <h1 class="text-3xl font-bold text-blue-700 text-center mb-6">🩺 Health Self-Diagnosis Tool</h1>
            
            <p class="text-gray-600 text-center mb-6">
                Select the symptoms you are currently experiencing from the checklist below.  
                Our system will analyze your choices and provide possible conditions along with first aid recommendations.  
                <span class="text-sm text-gray-500">⚠️ This tool is for educational purposes only. Please consult a healthcare professional for medical advice.</span>
            </p>

            <form method="POST" class="space-y-4">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <?php foreach ($symptomOptions as $symptom): ?>
                        <label class="flex items-center space-x-2 bg-gray-50 border rounded-lg px-3 py-2 hover:bg-blue-50 cursor-pointer">
                            <input type="checkbox" name="symptoms[]" value="<?= htmlspecialchars($symptom) ?>" class="text-blue-600 rounded focus:ring focus:ring-blue-200">
                            <span class="text-gray-700"><?= htmlspecialchars($symptom) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-6">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition">
                        Get Diagnosis
                    </button>
                </div>
            </form>

            <?php if (!empty($diagnosis)): ?>
                <div class="mt-8 border-t pt-6">
                    <h2 class="text-2xl font-bold text-blue-700 mb-4">📝 Diagnosis Report</h2>
                    <?= $diagnosis ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
