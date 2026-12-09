<?php
$apiKey = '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'; // Replace with your OpenAI API key

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the user-entered topic from the POST request
    $topic = $_POST["topic"];

    // Define the data you want to send in the API request, including the "model" parameter
    $data = array(
        'messages' => array(
            array(
                'role' => 'system',
                'content' => 'You are a developers AI assistant who generate codes of UI Components like buttons, checkboxes, cards and all other component which get use to make website in HTML, CSS and Javascript as per description,  and do not give response to any other query rather than generating codes',
            ),
            array(
                'role' => 'user',
                'content' => $topic,
            ),
        ),
        'model' => 'gpt-3.5-turbo', // Specify the desired model here
        'temperature' => 1,
        'max_tokens' => 1400,
        'top_p' => 1,
        'frequency_penalty' => 0,
        'presence_penalty' => 0,
    );

    // Convert the data to JSON format
    $jsonData = json_encode($data);

    // Send the API request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.openai.com/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        echo 'cURL error: ' . curl_error($ch); // Handle cURL errors
    } else {
        // Decode the JSON response from the API
        $responseData = json_decode($response, true);

        // Extract the response message from ChatGPT
        $chatGptResponse = $responseData['choices'][0]['message']['content'];

        // Set the content type header to indicate plain text
        header('Content-Type: text/plain');

        // Echo the response message from ChatGPT
        echo $chatGptResponse;
    }

    curl_close($ch);
}
?>
