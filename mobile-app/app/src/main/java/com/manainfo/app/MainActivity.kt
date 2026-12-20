package com.manainfo.app

import android.content.Intent
import android.net.Uri
import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.ArrowForward
import androidx.compose.material.icons.filled.Search
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import kotlinx.coroutines.delay
import org.json.JSONArray
import java.net.HttpURLConnection
import java.net.URL

private const val SITE = "https://manainfo.com"
private data class Article(val title: String, val excerpt: String, val url: String, val date: String)

private suspend fun loadArticles(search: String = ""): List<Article> = withContext(Dispatchers.IO) {
    val endpoint = "$SITE/wp-json/wp/v2/posts?per_page=12&_fields=title,excerpt,link,date" +
        if (search.isNotBlank()) "&search=" + Uri.encode(search) else ""
    val connection = (URL(endpoint).openConnection() as HttpURLConnection).apply {
        requestMethod = "GET"
        connectTimeout = 12000
        readTimeout = 12000
        setRequestProperty("Accept", "application/json")
    }
    try {
        val body = connection.inputStream.bufferedReader().use { it.readText() }
        val json = JSONArray(body)
        (0 until json.length()).map { i ->
            val item = json.getJSONObject(i)
            Article(
                title = item.optJSONObject("title")?.optString("rendered").orEmpty().stripHtml(),
                excerpt = item.optJSONObject("excerpt")?.optString("rendered").orEmpty().stripHtml(),
                url = item.optString("link", SITE),
                date = item.optString("date").take(10)
            )
        }
    } finally { connection.disconnect() }
}

private fun String.stripHtml(): String = replace(Regex("<[^>]*>"), " ")
    .replace("&nbsp;", " ").replace("&amp;", "&").replace("&#8217;", "’")
    .replace(Regex("\\s+"), " ").trim()

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContent { MaterialTheme { ManaInfoHome() } }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
private fun ManaInfoHome() {
    val context = LocalContext.current
    var telugu by remember { mutableStateOf(true) }
    var search by remember { mutableStateOf("") }
    var articles by remember { mutableStateOf<List<Article>>(emptyList()) }
    var loading by remember { mutableStateOf(true) }
    var error by remember { mutableStateOf(false) }
    var refreshKey by remember { mutableIntStateOf(0) }
    val categories = listOf(
        Triple("పౌర సేవలు", "Citizen Services", "$SITE/citizen-services/"),
        Triple("ప్రభుత్వ పథకాలు", "Government Schemes", "$SITE/government-schemes/"),
        Triple("భూమి & ఆస్తి", "Land & Property", "$SITE/land-property-services/"),
        Triple("ఫైనాన్స్ & బ్యాంకింగ్", "Finance & Banking", "$SITE/financial-services/"),
        Triple("ఆదాయపు పన్ను & GST", "Income Tax & GST", "$SITE/income-tax-gst/"),
        Triple("పశుసంవర్ధక & వ్యవసాయం", "Livestock & Farming", "$SITE/livestock-farming/"),
        Triple("టెక్నాలజీ", "Technology", "$SITE/technology-digital-services/"),
        Triple("స్టడీ మెటీరియల్", "Study Materials", "$SITE/study-materials/")
    )
    LaunchedEffect(search, refreshKey) {
        delay(350)
        loading = true
        error = false
        try { articles = loadArticles(search) } catch (_: Exception) { error = true }
        loading = false
    }
    Scaffold(
        topBar = {
            TopAppBar(
                title = { Column {
                    Text("MANAINFO", fontWeight = FontWeight.ExtraBold)
                    Text(if (telugu) "తెలంగాణ సేవలు & ప్రాక్టికల్ గైడ్స్" else "Telangana Services & Practical Guides",
                        style = MaterialTheme.typography.labelSmall)
                } },
                actions = {
                    TextButton(onClick = { telugu = !telugu }) {
                        Text(if (telugu) "తెలుగు | EN" else "EN | తెలుగు")
                    }
                }
            )
        }
    ) { padding ->
        LazyColumn(
            modifier = Modifier.fillMaxSize().padding(padding),
            contentPadding = PaddingValues(16.dp),
            verticalArrangement = Arrangement.spacedBy(14.dp)
        ) {
            item {
                Card(colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.primaryContainer),
                    shape = RoundedCornerShape(22.dp)) {
                    Column(Modifier.padding(20.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                        Text(if (telugu) "మీకు అవసరమైన సమాచారం ఒక్కచోటే" else "Useful information, all in one place",
                            style = MaterialTheme.typography.headlineSmall, fontWeight = FontWeight.Bold)
                        Text(if (telugu) "MeeSeva, Bhu Bharati, ప్రభుత్వ పథకాలు, పన్నులు, భూమి పత్రాలు మరియు మరిన్ని."
                            else "MeeSeva, Bhu Bharati, government schemes, taxation, land documents and more.")
                        Button(onClick = { context.startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(SITE))) }) {
                            Text(if (telugu) "వెబ్‌సైట్ తెరవండి" else "Visit Website")
                            Spacer(Modifier.width(6.dp)); Icon(Icons.Default.ArrowForward, null)
                        }
                    }
                }
            }
            item {
                OutlinedTextField(
                    value = search, onValueChange = { search = it },
                    modifier = Modifier.fillMaxWidth(),
                    placeholder = { Text(if (telugu) "వ్యాసాలు వెతకండి..." else "Search guides and articles...") },
                    leadingIcon = { Icon(Icons.Default.Search, null) },
                    singleLine = true, shape = RoundedCornerShape(16.dp)
                )
            }
            item { Text(if (telugu) "సేవల విభాగాలు" else "Explore Categories",
                style = MaterialTheme.typography.titleLarge, fontWeight = FontWeight.Bold) }
            items(categories) { category ->
                Card(
                    modifier = Modifier.fillMaxWidth().clickable {
                        context.startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(category.third)))
                    },
                    shape = RoundedCornerShape(16.dp),
                    colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.surfaceVariant)
                ) {
                    Row(Modifier.padding(16.dp), verticalAlignment = Alignment.CenterVertically) {
                        Column(Modifier.weight(1f)) {
                            Text(if (telugu) category.first else category.second, fontWeight = FontWeight.SemiBold)
                            Text(if (telugu) category.second else category.first, style = MaterialTheme.typography.labelSmall)
                        }
                        Icon(Icons.Default.ArrowForward, null)
                    }
                }
            }
            item { Text(if (telugu) "తాజా కథనాలు" else "Latest Articles",
                style = MaterialTheme.typography.titleLarge, fontWeight = FontWeight.Bold) }
            if (loading) item { LinearProgressIndicator(Modifier.fillMaxWidth()) }
            if (error) item {
                Column(verticalArrangement = Arrangement.spacedBy(6.dp)) {
                    Text(if (telugu) "కథనాలు లోడ్ కాలేదు. ఇంటర్నెట్ కనెక్షన్ తనిఖీ చేయండి." else "Could not load articles. Check your connection.")
                    OutlinedButton(onClick = { refreshKey++ }) { Text(if (telugu) "మళ్లీ ప్రయత్నించండి" else "Try again") }
                }
            }
            if (!loading && !error && articles.isEmpty()) item {
                Text(if (telugu) "కథనాలు కనుగొనబడలేదు." else "No articles found.")
            }
            items(articles) { article ->
                Card(
                    modifier = Modifier.fillMaxWidth().clickable {
                        context.startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(article.url)))
                    },
                    shape = RoundedCornerShape(16.dp)
                ) {
                    Column(Modifier.padding(16.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                        Text(article.title, fontWeight = FontWeight.Bold)
                        if (article.excerpt.isNotBlank()) Text(article.excerpt, maxLines = 3,
                            style = MaterialTheme.typography.bodyMedium)
                        Text(article.date, style = MaterialTheme.typography.labelSmall,
                            color = MaterialTheme.colorScheme.primary)
                    }
                }
            }
            item {
                Text(if (telugu) "MANAINFO స్వతంత్ర సమాచార వెబ్‌సైట్; ప్రభుత్వ అధికారిక పోర్టల్ కాదు."
                    else "MANAINFO is an independent information website, not a government portal.",
                    style = MaterialTheme.typography.labelSmall)
                TextButton(onClick = { context.startActivity(Intent(Intent.ACTION_VIEW, Uri.parse("$SITE/privacy-policy/"))) }) {
                    Text(if (telugu) "గోప్యతా విధానం" else "Privacy Policy")
                }
                TextButton(onClick = { context.startActivity(Intent(Intent.ACTION_VIEW, Uri.parse("$SITE/contact-2/"))) }) {
                    Text(if (telugu) "సంప్రదించండి" else "Contact MANAINFO")
                }
            }
        }
    }
}
