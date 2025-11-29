<?php
class RPCClient {
    private $url;

    public function __construct($url) {
        $this->url = $url;
    }

    // GET request
    public function get($params = []) {
        $query = http_build_query($params);
        $response = file_get_contents($this->url . '?' . $query);
        return json_decode($response, true);
    }

    // POST request
    public function post($params = []) {
        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($params)
            ]
        ];
        $context  = stream_context_create($options);
        $response = file_get_contents($this->url, false, $context);
        return json_decode($response, true);
    }
}
