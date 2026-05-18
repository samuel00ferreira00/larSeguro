#include <WiFi.h>
#include <HTTPClient.h>

// WiFi
const char* WIFI_SSID = "Samuel SF";
const char* WIFI_PASSWORD = "xeh2025-";

// API
const char* API_URL = "http://192.168.1.158/larSeguro/api/sensor_event.php";
const char* SHARED_TOKEN = "larseguro-iot-2026";
const int UTENTE_ID = 2;

// Sensor PIR
const int PIR_PIN = 14;
const unsigned long EVENT_COOLDOWN_MS = 10000;

// Divisao do sensor, deve corresponder ao contrato da API.
const char* ROOM = "sala";

// Controlo de estado
bool movimentoAtivo = false;
unsigned long ultimoEnvioMs = 0;

// ============================
// Conectar ao WiFi
// ============================
void conectarWiFi() {
  Serial.println("=================================");
  Serial.println("ETAPA 1: Conexão WiFi");
  Serial.println("=================================");

  Serial.print("A ligar ao WiFi: ");
  Serial.println(WIFI_SSID);

  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  int tentativas = 0;

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
    tentativas++;

    if (tentativas % 10 == 0) {
      Serial.println();
      Serial.println("Ainda tentando conectar...");
    }
  }

  Serial.println();
  Serial.println("✅ WiFi conectado com sucesso!");
  Serial.print("📡 IP do ESP32: ");
  Serial.println(WiFi.localIP());
}

// ============================
// Enviar evento para API
// ============================
void enviarEventoMovimento() {
  Serial.println("=================================");
  Serial.println("ETAPA 3: Envio para API");
  Serial.println("=================================");

  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("⚠️ WiFi desconectado. Reconectando...");
    conectarWiFi();
  }

  HTTPClient http;

  Serial.print("Conectando à API: ");
  Serial.println(API_URL);

  http.begin(API_URL);
  http.addHeader("Content-Type", "application/json");

  String json = "{";
  json += "\"token\":\"";
  json += SHARED_TOKEN;
  json += "\",";
  json += "\"utente_id\":";
  json += String(UTENTE_ID);
  json += ",";
  json += "\"event_type\":\"room_motion\",";
  json += "\"room\":\"";
  json += ROOM;
  json += "\"";
  json += "}";

  Serial.println("📤 JSON enviado:");
  Serial.println(json);

  int httpResponseCode = http.POST(json);

  Serial.print("Código HTTP recebido: ");
  Serial.println(httpResponseCode);

  if (httpResponseCode > 0) {
    String response = http.getString();
    Serial.println("📥 Resposta do servidor:");
    Serial.println(response);
  } else {
    Serial.print("❌ Erro no envio HTTP: ");
    Serial.println(httpResponseCode);
  }

  http.end();
}

// ============================
// Setup
// ============================
void setup() {
  Serial.begin(115200);
  delay(1000);

  Serial.println("=================================");
  Serial.println("ETAPA 0: Inicialização");
  Serial.println("=================================");

  pinMode(PIR_PIN, INPUT_PULLDOWN);

  Serial.println("Sensor PIR configurado no pino 14");
  Serial.println("Aguardando estabilização do sensor...");
  delay(5000);

  conectarWiFi();

  Serial.println("=================================");
  Serial.println("Sistema pronto!");
  Serial.println("=================================");
}

// ============================
// Loop principal
// ============================
void loop() {
  int estadoPIR = digitalRead(PIR_PIN);

  Serial.print("Estado do sensor PIR: ");
  Serial.println(estadoPIR);

  if (estadoPIR == HIGH && !movimentoAtivo) {
    unsigned long agora = millis();

    if ((agora - ultimoEnvioMs) < EVENT_COOLDOWN_MS) {
      Serial.println("⏱️ Movimento ignorado para evitar envios repetidos.");
      delay(500);
      return;
    }

    movimentoAtivo = true;
    ultimoEnvioMs = agora;

    Serial.print("🚨 Movimento detectado em ");
    Serial.println(ROOM);
    enviarEventoMovimento();
  }

  if (estadoPIR == LOW && movimentoAtivo) {
    movimentoAtivo = false;
    Serial.println("✅ Ambiente sem movimento.");
  }

  delay(2000);
}
