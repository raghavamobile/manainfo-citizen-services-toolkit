package com.manainfo.app

import android.annotation.SuppressLint
import android.os.Bundle
import android.webkit.CookieManager
import android.webkit.WebChromeClient
import android.webkit.WebResourceRequest
import android.webkit.WebSettings
import android.webkit.WebView
import android.webkit.WebViewClient
import androidx.activity.ComponentActivity
import androidx.activity.compose.BackHandler
import androidx.activity.compose.setContent
import androidx.compose.foundation.horizontalScroll
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.text.KeyboardActions
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.ArrowBack
import androidx.compose.material.icons.filled.ArrowForward
import androidx.compose.material.icons.filled.Home
import androidx.compose.material.icons.filled.Refresh
import androidx.compose.material.icons.filled.Search
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.ImeAction
import androidx.compose.ui.unit.dp
import androidx.compose.ui.viewinterop.AndroidView

private const val HOME_URL = "https://manainfo.com/"

private data class AppCategory(val te: String, val en: String, val url: String)

private val appCategories = listOf(
    AppCategory("హోమ్", "Home", HOME_URL),
    AppCategory("పౌర సేవలు", "Citizen Services", "https://manainfo.com/citizen-services/"),
    AppCategory("ప్రభుత్వ పథకాలు", "Government Schemes", "https://manainfo.com/government-schemes/"),
    AppCategory("భూమి & ఆస్తి", "Land & Property", "https://manainfo.com/land-property-services/"),
    AppCategory("ఫైనాన్స్", "Finance", "https://manainfo.com/financial-services/"),
    AppCategory("ఆదాయపు పన్ను & GST", "Income Tax & GST", "https://manainfo.com/income-tax-gst/"),
    AppCategory("పశుసంవర్ధక", "Livestock", "https://manainfo.com/livestock-farming/"),
    AppCategory("టెక్నాలజీ", "Technology", "https://manainfo.com/technology-digital-services/"),
    AppCategory("స్టడీ మెటీరియల్", "Study Materials", "https://manainfo.com/study-materials/"),
    AppCategory("అప్లికేషన్ ఫారాలు", "Application Forms", "https://manainfo.com/application-forms/")
)

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContent { MaterialTheme { ManaInfoApp() } }
    }
}

@SuppressLint("SetJavaScriptEnabled")
@OptIn(ExperimentalMaterial3Api::class)
@Composable
private fun ManaInfoApp() {
    var telugu by remember { mutableStateOf(true) }
    var currentUrl by remember { mutableStateOf(HOME_URL) }
    var pageTitle by remember { mutableStateOf("MANAINFO") }
    var progress by remember { mutableIntStateOf(0) }
    var searchText by remember { mutableStateOf("") }
    var webView by remember { mutableStateOf<WebView?>(null) }
    var canGoBack by remember { mutableStateOf(false) }
    var canGoForward by remember { mutableStateOf(false) }

    fun refreshNavigationState(view: WebView?) {
        canGoBack = view?.canGoBack() == true
        canGoForward = view?.canGoForward() == true
    }

    fun openInApp(url: String) {
        if (url.startsWith("https://") || url.startsWith("http://")) {
            currentUrl = url
            webView?.loadUrl(url)
        }
    }

    BackHandler(enabled = canGoBack) {
        webView?.goBack()
        refreshNavigationState(webView)
    }

    Scaffold(
        topBar = {
            Column {
                TopAppBar(
                    title = {
                        Column {
                            Text("MANAINFO", fontWeight = FontWeight.ExtraBold)
                            Text(
                                pageTitle.take(42),
                                style = MaterialTheme.typography.labelSmall,
                                maxLines = 1
                            )
                        }
                    },
                    actions = {
                        TextButton(onClick = { telugu = !telugu }) {
                            Text(if (telugu) "తెలుగు" else "EN")
                        }
                    }
                )
                if (progress in 1..99) {
                    LinearProgressIndicator(
                        progress = { progress / 100f },
                        modifier = Modifier.fillMaxWidth()
                    )
                }
                Row(
                    modifier = Modifier.fillMaxWidth().padding(horizontal = 8.dp, vertical = 2.dp),
                    horizontalArrangement = Arrangement.spacedBy(4.dp),
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    IconButton(onClick = {
                        webView?.goBack()
                        refreshNavigationState(webView)
                    }, enabled = canGoBack) { Icon(Icons.Default.ArrowBack, "Back") }
                    IconButton(onClick = {
                        webView?.goForward()
                        refreshNavigationState(webView)
                    }, enabled = canGoForward) { Icon(Icons.Default.ArrowForward, "Forward") }
                    IconButton(onClick = { openInApp(HOME_URL) }) {
                        Icon(Icons.Default.Home, "Home")
                    }
                    IconButton(onClick = { webView?.reload() }) {
                        Icon(Icons.Default.Refresh, "Refresh")
                    }
                }
                Row(
                    modifier = Modifier.fillMaxWidth().padding(horizontal = 12.dp, vertical = 4.dp),
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    OutlinedTextField(
                        value = searchText,
                        onValueChange = { searchText = it },
                        modifier = Modifier.weight(1f),
                        singleLine = true,
                        shape = RoundedCornerShape(14.dp),
                        placeholder = {
                            Text(if (telugu) "MANAINFOలో వెతకండి..." else "Search MANAINFO...")
                        },
                        keyboardOptions = KeyboardOptions(imeAction = ImeAction.Search),
                        keyboardActions = KeyboardActions(onSearch = {
                            if (searchText.isNotBlank()) {
                                openInApp("https://manainfo.com/?s=" + java.net.URLEncoder.encode(searchText, "UTF-8"))
                            }
                        })
                    )
                    IconButton(onClick = {
                        if (searchText.isNotBlank()) {
                            openInApp("https://manainfo.com/?s=" + java.net.URLEncoder.encode(searchText, "UTF-8"))
                        }
                    }) { Icon(Icons.Default.Search, "Search") }
                }
                Row(
                    modifier = Modifier.fillMaxWidth().horizontalScroll(rememberScrollState()).padding(horizontal = 8.dp),
                    horizontalArrangement = Arrangement.spacedBy(6.dp)
                ) {
                    appCategories.forEach { category ->
                        AssistChip(
                            onClick = { openInApp(category.url) },
                            label = { Text(if (telugu) category.te else category.en) }
                        )
                    }
                }
            }
        },
        bottomBar = {
            Surface(shadowElevation = 4.dp) {
                Row(
                    modifier = Modifier.fillMaxWidth().navigationBarsPadding().padding(10.dp),
                    horizontalArrangement = Arrangement.SpaceBetween,
                    verticalAlignment = Alignment.CenterVertically
                ) {
                    Text(
                        if (telugu) "MANAINFO స్వతంత్ర సమాచార వేదిక" else "MANAINFO Independent Information Portal",
                        style = MaterialTheme.typography.labelSmall
                    )
                    TextButton(onClick = { openInApp("https://manainfo.com/privacy-policy/") }) {
                        Text(if (telugu) "గోప్యత" else "Privacy")
                    }
                }
            }
        }
    ) { padding ->
        AndroidView(
            modifier = Modifier.fillMaxSize().padding(padding),
            factory = { context ->
                WebView(context).apply {
                    settings.javaScriptEnabled = true
                    settings.domStorageEnabled = true
                    settings.loadsImagesAutomatically = true
                    settings.javaScriptCanOpenWindowsAutomatically = false
                    settings.setSupportMultipleWindows(false)
                    settings.cacheMode = WebSettings.LOAD_DEFAULT
                    settings.mixedContentMode = WebSettings.MIXED_CONTENT_NEVER_ALLOW
                    settings.allowFileAccess = false
                    settings.allowContentAccess = false
                    CookieManager.getInstance().setAcceptCookie(true)
                    CookieManager.getInstance().setAcceptThirdPartyCookies(this, false)
                    webChromeClient = object : WebChromeClient() {
                        override fun onProgressChanged(view: WebView?, newProgress: Int) {
                            progress = newProgress
                        }

                        override fun onReceivedTitle(view: WebView?, title: String?) {
                            pageTitle = title?.takeIf { it.isNotBlank() } ?: "MANAINFO"
                        }
                    }
                    webViewClient = object : WebViewClient() {
                        override fun shouldOverrideUrlLoading(
                            view: WebView?,
                            request: WebResourceRequest?
                        ): Boolean {
                            val scheme = request?.url?.scheme?.lowercase()
                            // Keep all normal web links (including third-party links) in this WebView.
                            // Do not launch Chrome or another browser from the app.
                            return scheme != "http" && scheme != "https"
                        }

                        @Deprecated("Deprecated in Android API")
                        override fun shouldOverrideUrlLoading(view: WebView?, url: String?): Boolean {
                            val scheme = runCatching { android.net.Uri.parse(url).scheme?.lowercase() }.getOrNull()
                            return scheme != "http" && scheme != "https"
                        }

                        override fun onPageFinished(view: WebView?, url: String?) {
                            super.onPageFinished(view, url)
                            if (!url.isNullOrBlank()) currentUrl = url
                            refreshNavigationState(view)
                            // Force links that request a new tab to stay in the current in-app WebView.
                            view?.evaluateJavascript(
                                "document.querySelectorAll('a[target=_blank]').forEach(function(a){a.target='_self';});",
                                null
                            )
                        }
                    }
                    webView = this
                    loadUrl(HOME_URL)
                }
            },
            update = { view ->
                if (view.url != currentUrl && currentUrl.isNotBlank()) view.loadUrl(currentUrl)
                webView = view
            }
        )
    }
}
