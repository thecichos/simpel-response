<?php

namespace SimpleResponse;

class Response
{
	const int HTTP_OK = 200;
	const int HTTP_MOVED_PERMANENTLY = 301;
	const int HTTP_MOVED_TEMPORARILY = 302;
	const int HTTP_BAD_REQUEST = 400;
	const int HTTP_UNAUTHORIZED = 401;
	const int HTTP_FORBIDDEN = 403;
	const int HTTP_NOT_FOUND = 404;
	const int HTTP_INTERNAL_SERVER_ERROR = 500;
	private int $statusCode = self::HTTP_OK;
	private array $headers = [];
	private string $body = '';

	public function __construct(string $body = '', int $statusCode = self::HTTP_OK)
	{
		$this->body = $body;
		$this->statusCode = $statusCode;
	}

	public function setStatusCode(int $code): self
	{
		$this->statusCode = $code;
		return $this;
	}

	public function addHeader(string $name, string $value): self
	{
		$this->headers[$name] = $value;
		return $this;
	}

	/**
	 * Helper to create a JSON response
	 */
	public static function json(mixed $data, int $statusCode = self::HTTP_OK): self
	{
		$response = new self(json_encode($data), $statusCode);
		$response->addHeader('Content-Type', 'application/json');
		return $response;
	}

	public static function html(string $html, int $statusCode = self::HTTP_OK): self
	{
		$response = new self($html, $statusCode);
		$response->addHeader('Content-Type', 'text/html');
		return $response;
	}

	public static function image(string $imagePath, int $statusCode = self::HTTP_OK): self
	{
		if (!file_exists($imagePath)) {
			return new self('Image not found', self::HTTP_NOT_FOUND);
		}

		$mimeType = mime_content_type($imagePath);
		$imageData = file_get_contents($imagePath);

		$response = new self($imageData, $statusCode);
		$response->addHeader('Content-Type', $mimeType);

		return $response;
	}

	public static function svg(string $svg, int $statusCode = self::HTTP_OK): self
	{
		$response = new self($svg, $statusCode);
		$response->addHeader('Content-Type', "image/svg+xml");

		return $response;
	}

	public static function style(string $filePath, int $statusCode = self::HTTP_OK): self
	{
		$response = new self(file_get_contents($filePath), $statusCode);
		$response->addHeader('Content-Type', "text/css");

		return $response;
	}

	public static function js(string $filePath, int $statusCode = self::HTTP_OK): self
	{
		$response = new self(file_get_contents($filePath), $statusCode);
		$response->addHeader('Content-Type', "application/javascript");

		return $response;
	}

	/**
	 * Helper to create a Redirect
	 */
	public static function redirect(string $url, int $statusCode = self::HTTP_MOVED_TEMPORARILY): self
	{
		$response = new self('', $statusCode);
		$response->addHeader('Location', $url);
		return $response;
	}

	/**
	 * Sends the headers and the body to the client
	 */
	public function send(): void
	{
		// 1. Send Status Code
		http_response_code($this->statusCode);

		// 2. Send Headers
		foreach ($this->headers as $name => $value) {
			header("$name: $value");
		}

		// 3. Send Body
		echo $this->body;
	}
}