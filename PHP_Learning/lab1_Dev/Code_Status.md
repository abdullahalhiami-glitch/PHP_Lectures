# **HTTP Status Codes – Complete Beginner-Friendly Guide**

HTTP status codes are three-digit numbers returned by a web server when a browser, application, or another client sends an HTTP request.

They help you understand what happened when you tried to access a website or resource.

For example:

- **200** – Everything worked successfully.
- **301** – The page has permanently moved.
- **400** – The request was invalid.
- **401** – Authentication is required.
- **403** – Access is forbidden.
- **404** – The requested page was not found.
- **500** – Something went wrong on the server.

HTTP status codes are divided into **five main categories**:

| Category | Range   | Meaning       |
| -------- | ------- | ------------- |
| 1xx      | 100–199 | Informational |
| 2xx      | 200–299 | Success       |
| 3xx      | 300–399 | Redirection   |
| 4xx      | 400–499 | Client errors |
| 5xx      | 500–599 | Server errors |

Below is an organized reference containing more than 30 codes, with simple explanations and practical examples.

## **1. Informational responses (100–199)**

1xx – Informational

The server has received the request and is communicating that processing is continuing or that additional information is available.

```
## 1xx – Informational Responses

| Code | Name | Simple Explanation |
|---|---|---|
| 100 | Continue | The server says you can continue sending your request. |
| 101 | Switching Protocols | The server is switching to another communication protocol. |
| 102 | Processing | The server received the request and is still processing it. (Deprecated) |
| 103 | Early Hints | The server sends early information so the browser can start loading resources sooner. |
```

## **2. Successful responses (200–299)**

2xx – Success

The request was successfully received and processed. These are generally good responses.

```
## 2xx – Successful Responses

| Code | Name | Simple Explanation |
|---|---|---|
| 200 | OK | The request was successful. |
| 201 | Created | A new resource was successfully created. |
| 202 | Accepted | The request was accepted, but processing is not finished yet. |
| 203 | Non-Authoritative Information | The returned information came from a modified or intermediate source. |
| 204 | No Content | The request succeeded, but there is no response content to display. |
| 205 | Reset Content | The request succeeded, and the client should reset its current view or form. |
| 206 | Partial Content | The server returned only part of the requested resource. |
| 207 | Multi-Status | The response contains results for multiple resources. |
| 208 | Already Reported | A resource has already been reported in a previous part of the response. |
| 226 | IM Used | The server returned a resource using a special delta-update mechanism. |
```

**Practical examples:**

- `200`: You successfully opened a webpage.
- `201`: You registered a new account.
- `202`: You submitted a file for background processing.
- `204`: You deleted an item successfully, and the server returned no content.
- `206`: Your browser downloaded part of a large video or file.

## **3. Redirection responses (300–399)**

3xx – Redirection

The requested resource is available somewhere else, or the browser needs to take another action to complete the request.

```
## 3xx – Redirection Responses

| Code | Name | Simple Explanation |
|---|---|---|
| 300 | Multiple Choices | Several versions of the requested resource are available. |
| 301 | Moved Permanently | The webpage has permanently moved to another URL. |
| 302 | Found | The webpage is temporarily available at another URL. |
| 303 | See Other | The browser should visit another URL using a GET request. |
| 304 | Not Modified | The resource has not changed, so the browser can use its cached copy. |
| 305 | Use Proxy | The resource must be accessed through a proxy. (Deprecated) |
| 306 | Unused | This status code is no longer used. |
| 307 | Temporary Redirect | The resource has temporarily moved, and the original request method must be preserved. |
| 308 | Permanent Redirect | The resource has permanently moved, and the original request method must be preserved. |
```

**Practical examples:**

- `301`: A website changes its address permanently.
- `302`: A website temporarily sends you to another page.
- `304`: Your browser loads a previously cached image because it has not changed.
- `307`: A POST request is redirected while keeping it as POST.
- `308`: A permanent redirect that preserves the original HTTP method.

## **4. Client error responses (400–499)**

4xx – Client Errors

The server received the request but could not fulfill it because of something related to the request, authentication, permissions, or other client-side conditions.

This category contains many of the errors you encounter while browsing websites.

```
## 4xx – Client Error Responses

| Code | Name | Simple Explanation |
|---|---|---|
| 400 | Bad Request | The request is invalid or incorrectly formatted. |
| 401 | Unauthorized | You need to authenticate or log in to access the resource. |
| 402 | Payment Required | Payment is required. This code is reserved and rarely used. |
| 403 | Forbidden | You do not have permission to access this resource. |
| 404 | Not Found | The requested webpage or resource does not exist or cannot be found. |
| 405 | Method Not Allowed | The server does not allow the HTTP method used in the request. |
| 406 | Not Acceptable | The server cannot provide a response in a format acceptable to the client. |
| 407 | Proxy Authentication Required | You must authenticate with the proxy server. |
| 408 | Request Timeout | The server did not receive the complete request in time. |
| 409 | Conflict | The request conflicts with the current state of the resource. |
| 410 | Gone | The requested resource has been permanently removed. |
| 411 | Length Required | The server requires a Content-Length header. |
| 412 | Precondition Failed | A condition specified in the request was not satisfied. |
| 413 | Content Too Large | The request body is larger than the server allows. |
| 414 | URI Too Long | The requested URL is too long for the server to process. |
| 415 | Unsupported Media Type | The server does not support the format of the submitted data. |
| 416 | Range Not Satisfiable | The requested part of a file is unavailable. |
| 417 | Expectation Failed | The server cannot satisfy an expectation in the request. |
| 418 | Unused | A historically famous teapot joke code; currently designated unused by the HTTP standard. |
| 421 | Misdirected Request | The request was sent to a server that cannot handle it. |
| 422 | Unprocessable Content | The request is correctly formatted, but its content contains a semantic error. |
| 423 | Locked | The requested resource is locked. |
| 424 | Failed Dependency | The request failed because an earlier related request failed. |
| 425 | Too Early | The server refuses to process a request because it may be replayed. |
| 426 | Upgrade Required | The client must switch to a different protocol. |
| 428 | Precondition Required | The server requires a conditional request before processing it. |
| 429 | Too Many Requests | You sent too many requests in a short period. |
| 431 | Request Header Fields Too Large | The request headers are too large for the server to process. |
| 451 | Unavailable For Legal Reasons | Access to the resource is blocked for legal reasons. |
```

**Practical examples:**

- `400`: You send an API request with missing or invalid data.
- `401`: You try to access your account without logging in.
- `403`: You are logged in but do not have permission to open an administrator page.
- `404`: You visit a page that does not exist.
- `405`: You send a DELETE request to an endpoint that only supports GET.
- `409`: Two users attempt to modify the same resource and create a conflict.
- `413`: You upload a file that exceeds the server's size limit.
- `422`: You submit an invalid email address in an otherwise correctly formatted JSON request.
- `429`: You send too many API requests within the allowed time.
- `451`: A webpage cannot be accessed because of a legal restriction.

## **5. Server error responses (500–599)**

5xx – Server Errors

The server encountered a problem while trying to fulfill a request that appeared valid.

These errors generally indicate a problem with the server, its configuration, or another service it depends on.

```
## 5xx – Server Error Responses

| Code | Name | Simple Explanation |
|---|---|---|
| 500 | Internal Server Error | Something unexpected went wrong inside the server. |
| 501 | Not Implemented | The server does not support the functionality required by the request. |
| 502 | Bad Gateway | A server acting as a gateway received an invalid response from another server. |
| 503 | Service Unavailable | The server is temporarily unavailable, overloaded, or under maintenance. |
| 504 | Gateway Timeout | A gateway server did not receive a response in time from another server. |
| 505 | HTTP Version Not Supported | The server does not support the HTTP version used in the request. |
| 506 | Variant Also Negotiates | A server configuration problem occurred during content negotiation. |
| 507 | Insufficient Storage | The server cannot store the information needed to complete the request. |
| 508 | Loop Detected | The server detected an infinite loop while processing the request. |
| 510 | Not Extended | A required HTTP extension is not supported. (Obsoleted) |
| 511 | Network Authentication Required | You must authenticate to gain access to the network. |
```

**Practical examples:**

- `500`: Your website's backend code crashes unexpectedly.
- `501`: Your server does not implement a requested feature.
- `502`: A reverse proxy receives an invalid response from your application server.
- `503`: Your website is temporarily down for maintenance.
- `504`: Nginx waits for your backend application, but the backend takes too long to respond.
- `507`: The server has insufficient storage to complete an operation.
- `508`: A WebDAV server detects a loop in resource processing.
- `511`: A public Wi-Fi network requires you to sign in before accessing the internet.

## **6. Important differences between similar status codes**

These codes are easy to confuse, especially when working with APIs, backend development, and web servers.

| Codes       | Difference                                                                                |
| ----------- | ----------------------------------------------------------------------------------------- |
| 301 vs. 302 | 301 is permanent; 302 is temporary.                                                       |
| 401 vs. 403 | 401 means authentication is needed; 403 means access is forbidden.                        |
| 404 vs. 410 | 404 means not found; 410 means permanently gone.                                          |
| 400 vs. 422 | 400 means the request is invalid; 422 means its content cannot be processed semantically. |
| 502 vs. 504 | 502 means an invalid upstream response; 504 means the upstream response took too long.    |
| 500 vs. 503 | 500 is an unexpected server error; 503 means the service is temporarily unavailable.      |
| 200 vs. 201 | 200 means success; 201 means a resource was created.                                      |
| 202 vs. 204 | 202 means accepted for processing; 204 means successful with no response content.         |

## **7. The most important codes to memorize**

If you are learning web development, these are particularly useful:

## **Essential HTTP status codes**

# **200**

OK

# **201**

Created

# **301**

Moved Permanently

# **302**

Found

# **304**

Not Modified

# **400**

Bad Request

# **401**

Unauthorized

# **403**

Forbidden

# **404**

Not Found

# **405**

Method Not Allowed

# **408**

Request Timeout

# **409**

Conflict

# **413**

Content Too Large

# **422**

Unprocessable Content

# **429**

Too Many Requests

# **500**

Internal Server Error

# **502**

Bad Gateway

# **503**

Service Unavailable

# **504**

Gateway Timeout

# **511**

Network Authentication Required

## **8. Important technical notes**

1. HTTP status codes are not all errors. Codes from 200–299 indicate successful responses.
2. Not every registered status code is commonly implemented by web servers.
3. Some codes are deprecated, obsolete, reserved, or specific to extensions such as WebDAV.
4. Some servers use additional non-standard codes. For example, Nginx and Cloudflare may have their own error codes.
5. The status code alone does not always reveal the underlying problem. You may need server logs, browser developer tools, or API response details.

## **9. Official references**

These are useful resources for studying HTTP status codes:

- [MDN – HTTP response status codes](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Status?utm_source=chatgpt.com) — Beginner-friendly explanations and examples.
- [IANA – Official HTTP Status Code Registry](https://www.iana.org/assignments/http-status-codes?utm_source=chatgpt.com) — Official registered codes and their specifications.
- [RFC 9110 – HTTP Semantics](https://www.rfc-editor.org/rfc/rfc9110.pdf?utm_source=chatgpt.com) — Technical HTTP standard.

**Suggested next learning exercise:** I can prepare a practical HTTP status-code quiz with real-world browser and API scenarios so you can learn to recognize each error.

Daily HTTP status-code practice