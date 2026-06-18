using System.Text.Json.Serialization;

namespace EstacionReciclaje.Models;

public class RegistroRespuesta
{
    [JsonPropertyName("registro")]
    public RegistroDetalle? Registro { get; set; }

    [JsonPropertyName("puntos_ganados")]
    public int PuntosGanados { get; set; }

    [JsonPropertyName("puntos_totales")]
    public int PuntosTotales { get; set; }
}

public class RegistroDetalle
{
    [JsonPropertyName("id")]
    public int Id { get; set; }

    [JsonPropertyName("cantidad_kg")]
    public double CantidadKg { get; set; }

    [JsonPropertyName("puntos_obtenidos")]
    public int PuntosObtenidos { get; set; }

    [JsonPropertyName("created_at")]
    public string? CreadoEn { get; set; }
}
