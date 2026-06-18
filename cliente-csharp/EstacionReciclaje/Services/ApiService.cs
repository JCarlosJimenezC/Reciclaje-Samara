using System.Net.Http.Json;
using System.Text.Json;
using EstacionReciclaje.Models;

namespace EstacionReciclaje.Services;

public class ApiService
{
    private readonly HttpClient _http;
    private static readonly JsonSerializerOptions _jsonOpts = new() { PropertyNameCaseInsensitive = true };

    public ApiService(string baseUrl)
    {
        _http = new HttpClient { BaseAddress = new Uri(baseUrl) };
    }

    public async Task<Usuario?> ObtenerUsuarioAsync(string cedula)
    {
        try
        {
            var resp = await _http.GetAsync($"usuarios/{Uri.EscapeDataString(cedula)}");
            if (resp.StatusCode == System.Net.HttpStatusCode.NotFound) return null;
            resp.EnsureSuccessStatusCode();
            return await resp.Content.ReadFromJsonAsync<Usuario>(_jsonOpts);
        }
        catch (HttpRequestException)
        {
            return null;
        }
    }

    public async Task<List<Material>> ObtenerMaterialesAsync()
    {
        try
        {
            var lista = await _http.GetFromJsonAsync<List<Material>>("materiales", _jsonOpts);
            return lista ?? [];
        }
        catch (HttpRequestException)
        {
            return [];
        }
    }

    public async Task<RegistroRespuesta?> CrearRegistroAsync(int usuarioId, int materialId, int estacionId, double cantidadKg)
    {
        var payload = new
        {
            usuario_id  = usuarioId,
            material_id = materialId,
            estacion_id = estacionId,
            cantidad_kg = cantidadKg
        };

        try
        {
            var resp = await _http.PostAsJsonAsync("registros", payload);
            resp.EnsureSuccessStatusCode();
            return await resp.Content.ReadFromJsonAsync<RegistroRespuesta>(_jsonOpts);
        }
        catch (HttpRequestException)
        {
            return null;
        }
    }
}
