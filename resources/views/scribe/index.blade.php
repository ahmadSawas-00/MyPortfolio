<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Laravel API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-projects">
                                <a href="#endpoints-GETapi-v1-projects">GET api/v1/projects</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-projects--project_slug-">
                                <a href="#endpoints-GETapi-v1-projects--project_slug-">GET api/v1/projects/{project_slug}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-chat">
                                <a href="#endpoints-POSTapi-v1-chat">POST api/v1/chat</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-technologies">
                                <a href="#endpoints-GETapi-v1-technologies">GET api/v1/technologies</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: December 4, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost:8000</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-GETapi-v1-projects">GET api/v1/projects</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-projects">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/projects" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/projects"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-projects">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: &quot;01a2400c-1807-72f5-825f-74aa9b22a80d&quot;,
            &quot;title&quot;: &quot;Course Management System&quot;,
            &quot;type&quot;: &quot;Web System&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/course-management-system&quot;
            },
            &quot;technologies&quot;: [
                &quot;blade&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-181d-7831-8c7e-4777b086ba50&quot;,
            &quot;title&quot;: &quot;Portfolio&quot;,
            &quot;type&quot;: &quot;Web System&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/portfolio&quot;
            },
            &quot;technologies&quot;: [
                &quot;blade&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-182c-7d89-93e0-034f6cfe01a7&quot;,
            &quot;title&quot;: &quot;Mongodb Laravel Blog&quot;,
            &quot;type&quot;: &quot;Web System&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/mongodb-laravel-blog&quot;
            },
            &quot;technologies&quot;: [
                &quot;blade&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-1839-74d9-9c91-b7dcbd5353ba&quot;,
            &quot;title&quot;: &quot;Ai Article Processor Api&quot;,
            &quot;type&quot;: &quot;API&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/ai-article-processor-api&quot;
            },
            &quot;technologies&quot;: [
                &quot;blade&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-1842-7241-9f65-9986a1b9189a&quot;,
            &quot;title&quot;: &quot;Laravel Realtime Notification System&quot;,
            &quot;type&quot;: &quot;Web System&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/laravel-realtime-notification-system&quot;
            },
            &quot;technologies&quot;: [
                &quot;blade&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-184e-7c6e-a697-e2ff108b5af3&quot;,
            &quot;title&quot;: &quot;Laravel Ai Article Processor Api&quot;,
            &quot;type&quot;: &quot;API&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/laravel-ai-article-processor-api&quot;
            },
            &quot;technologies&quot;: [
                &quot;php&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-1857-74c8-97aa-3e5c2aa5f98c&quot;,
            &quot;title&quot;: &quot;Ecommerce Laravel Api&quot;,
            &quot;type&quot;: &quot;API&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/ecommerce-laravel-api&quot;
            },
            &quot;technologies&quot;: [
                &quot;php&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-1860-76d4-b1c0-fd46479eec5c&quot;,
            &quot;title&quot;: &quot;Home Services Django&quot;,
            &quot;type&quot;: &quot;Web System&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/home-services-django&quot;
            },
            &quot;technologies&quot;: [
                &quot;python&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-1869-7e0c-be35-f9d188606caa&quot;,
            &quot;title&quot;: &quot;Cat Dog Classification TensorFlow&quot;,
            &quot;type&quot;: &quot;Web System&quot;,
            &quot;overview&quot;: &quot;Backend repository engineered and maintained on GitHub.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/Cat-Dog-Classification-TensorFlow&quot;
            },
            &quot;technologies&quot;: [
                &quot;python&quot;
            ]
        },
        {
            &quot;id&quot;: &quot;01a2400c-1872-797c-a8d9-37e6b852c077&quot;,
            &quot;title&quot;: &quot;Speed Test &quot;,
            &quot;type&quot;: &quot;Web System&quot;,
            &quot;overview&quot;: &quot;It is a test of the speed of function execution in Python.&quot;,
            &quot;case_study&quot;: {
                &quot;challenge&quot;: &quot;Structuring clean, scalable backend architecture and reliable data flow.&quot;,
                &quot;solution&quot;: &quot;Implemented modular MVC patterns, clean REST endpoints, and optimized database queries.&quot;
            },
            &quot;links&quot;: {
                &quot;github&quot;: &quot;https://github.com/ahmadSawas-00/Speed-test-&quot;
            },
            &quot;technologies&quot;: [
                &quot;python&quot;
            ]
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;http://localhost:8000/api/v1/projects?page=1&quot;,
        &quot;last&quot;: &quot;http://localhost:8000/api/v1/projects?page=2&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: &quot;http://localhost:8000/api/v1/projects?page=2&quot;
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;last_page&quot;: 2,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost:8000/api/v1/projects?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;page&quot;: 1,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: &quot;http://localhost:8000/api/v1/projects?page=2&quot;,
                &quot;label&quot;: &quot;2&quot;,
                &quot;page&quot;: 2,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;http://localhost:8000/api/v1/projects?page=2&quot;,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;page&quot;: 2,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;http://localhost:8000/api/v1/projects&quot;,
        &quot;per_page&quot;: 10,
        &quot;to&quot;: 10,
        &quot;total&quot;: 15
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-projects" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-projects"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-projects"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-projects" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-projects">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-projects" data-method="GET"
      data-path="api/v1/projects"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-projects', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-projects"
                    onclick="tryItOut('GETapi-v1-projects');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-projects"
                    onclick="cancelTryOut('GETapi-v1-projects');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-projects"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/projects</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-projects"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-projects"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-projects--project_slug-">GET api/v1/projects/{project_slug}</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-projects--project_slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/projects/01a2400b-e633-79eb-baa6-cb66d2083ac1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/projects/01a2400b-e633-79eb-baa6-cb66d2083ac1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-projects--project_slug-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;No query results for model [App\\Models\\Project] 01a2400b-e633-79eb-baa6-cb66d2083ac1&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-projects--project_slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-projects--project_slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-projects--project_slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-projects--project_slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-projects--project_slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-projects--project_slug-" data-method="GET"
      data-path="api/v1/projects/{project_slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-projects--project_slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-projects--project_slug-"
                    onclick="tryItOut('GETapi-v1-projects--project_slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-projects--project_slug-"
                    onclick="cancelTryOut('GETapi-v1-projects--project_slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-projects--project_slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/projects/{project_slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-projects--project_slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-projects--project_slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>project_slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="project_slug"                data-endpoint="GETapi-v1-projects--project_slug-"
               value="01a2400b-e633-79eb-baa6-cb66d2083ac1"
               data-component="url">
    <br>
<p>The slug of the project. Example: <code>01a2400b-e633-79eb-baa6-cb66d2083ac1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-v1-chat">POST api/v1/chat</h2>

<p>
</p>



<span id="example-requests-POSTapi-v1-chat">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/v1/chat" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"message\": \"b\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/chat"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "message": "b"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-chat">
</span>
<span id="execution-results-POSTapi-v1-chat" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-chat"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-chat"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-chat" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-chat">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-chat" data-method="POST"
      data-path="api/v1/chat"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-chat', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-chat"
                    onclick="tryItOut('POSTapi-v1-chat');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-chat"
                    onclick="cancelTryOut('POSTapi-v1-chat');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-chat"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/chat</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-chat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-chat"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="message"                data-endpoint="POSTapi-v1-chat"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 500 characters. Example: <code>b</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-technologies">GET api/v1/technologies</h2>

<p>
</p>



<span id="example-requests-GETapi-v1-technologies">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/v1/technologies" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/v1/technologies"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-technologies">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;laravel&quot;,
        &quot;category&quot;: &quot;Framework&quot;,
        &quot;created_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;
    },
    {
        &quot;id&quot;: 2,
        &quot;name&quot;: &quot;mysql&quot;,
        &quot;category&quot;: &quot;Database&quot;,
        &quot;created_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;
    },
    {
        &quot;id&quot;: 3,
        &quot;name&quot;: &quot;phpunit&quot;,
        &quot;category&quot;: &quot;Tool&quot;,
        &quot;created_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;
    },
    {
        &quot;id&quot;: 4,
        &quot;name&quot;: &quot;websockets&quot;,
        &quot;category&quot;: &quot;Tool&quot;,
        &quot;created_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;
    },
    {
        &quot;id&quot;: 5,
        &quot;name&quot;: &quot;c++&quot;,
        &quot;category&quot;: &quot;Language&quot;,
        &quot;created_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;
    },
    {
        &quot;id&quot;: 6,
        &quot;name&quot;: &quot;python&quot;,
        &quot;category&quot;: &quot;Language&quot;,
        &quot;created_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-04T07:54:10.000000Z&quot;
    },
    {
        &quot;id&quot;: 7,
        &quot;name&quot;: &quot;php&quot;,
        &quot;category&quot;: &quot;Tool&quot;,
        &quot;created_at&quot;: &quot;2026-12-04T07:54:23.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-04T07:54:23.000000Z&quot;
    },
    {
        &quot;id&quot;: 8,
        &quot;name&quot;: &quot;blade&quot;,
        &quot;category&quot;: &quot;Tool&quot;,
        &quot;created_at&quot;: &quot;2026-12-04T07:54:24.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-12-04T07:54:24.000000Z&quot;
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-technologies" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-technologies"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-technologies"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-technologies" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-technologies">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-technologies" data-method="GET"
      data-path="api/v1/technologies"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-technologies', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-technologies"
                    onclick="tryItOut('GETapi-v1-technologies');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-technologies"
                    onclick="cancelTryOut('GETapi-v1-technologies');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-technologies"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/technologies</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-technologies"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-technologies"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
