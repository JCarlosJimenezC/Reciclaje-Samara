using System.Text.Json.Serialization;

namespace EstacionReciclaje.Models;

public class Material
{
    [JsonPropertyName("id")]
    public int Id { get; set; }

    [JsonPropertyName("nombre")]
    public string Nombre { get; set; } = string.Empty;

    [JsonPropertyName("puntos_por_kg")]
    public double PuntosPorKg { get; set; }

    [JsonPropertyName("unidad")]
    public string Unidad { get; set; } = "kg";

    [JsonPropertyName("descripcion")]
    public string? Descripcion { get; set; }
}
