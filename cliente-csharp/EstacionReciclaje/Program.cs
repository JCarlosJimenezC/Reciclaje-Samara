using EstacionReciclaje.Services;

const string API_BASE = "http://localhost:8000/api/";
const int    ESTACION_ID = 1; // ID de esta estación física

var api = new ApiService(API_BASE);

MostrarBienvenida();

while (true)
{
    Console.WriteLine();
    Console.ForegroundColor = ConsoleColor.Cyan;
    Console.WriteLine("══════════════════════════════════════════");
    Console.WriteLine("      ESTACIÓN DE RECICLAJE — SÁMARA");
    Console.WriteLine("══════════════════════════════════════════");
    Console.ResetColor();
    Console.Write("  Ingrese su cédula (o 'salir' para cerrar): ");
    var entrada = Console.ReadLine()?.Trim();

    if (string.IsNullOrEmpty(entrada)) continue;
    if (entrada.Equals("salir", StringComparison.OrdinalIgnoreCase)) break;

    // 1. Buscar usuario
    Console.WriteLine("\n  Buscando usuario...");
    var usuario = await api.ObtenerUsuarioAsync(entrada);

    if (usuario is null)
    {
        Console.ForegroundColor = ConsoleColor.Red;
        Console.WriteLine($"  No se encontró un usuario con cédula '{entrada}'.");
        Console.ResetColor();
        Console.Write("  ¿Desea registrarse? (s/n): ");
        if (Console.ReadLine()?.Trim().ToLower() == "s")
            Console.WriteLine("  Por favor regístrese en el panel web: http://localhost:8000/admin/usuarios/create");
        continue;
    }

    Console.ForegroundColor = ConsoleColor.Green;
    Console.WriteLine($"\n  ¡Bienvenido/a, {usuario.Nombre}!");
    Console.ResetColor();
    Console.WriteLine($"  Puntos acumulados: {usuario.PuntosTotales:N0} pts");

    // 2. Cargar materiales
    var materiales = await api.ObtenerMaterialesAsync();
    if (materiales.Count == 0)
    {
        Console.ForegroundColor = ConsoleColor.Red;
        Console.WriteLine("\n  No se pudo conectar con el servidor. Intente más tarde.");
        Console.ResetColor();
        continue;
    }

    Console.WriteLine("\n  ┌─ MATERIALES ACEPTADOS ─────────────────┐");
    for (int i = 0; i < materiales.Count; i++)
    {
        var m = materiales[i];
        Console.WriteLine($"  │  [{i + 1}] {m.Nombre,-20} {m.PuntosPorKg,6:N1} pts/{m.Unidad}");
    }
    Console.WriteLine("  └────────────────────────────────────────┘");

    // 3. Seleccionar material
    Console.Write("\n  Seleccione material (número): ");
    if (!int.TryParse(Console.ReadLine(), out int opcion) || opcion < 1 || opcion > materiales.Count)
    {
        Console.WriteLine("  Opción inválida.");
        continue;
    }
    var materialElegido = materiales[opcion - 1];

    // 4. Cantidad
    Console.Write($"  Ingrese la cantidad en {materialElegido.Unidad}: ");
    if (!double.TryParse(Console.ReadLine()?.Replace(',', '.'),
            System.Globalization.NumberStyles.Any,
            System.Globalization.CultureInfo.InvariantCulture, out double cantidad)
        || cantidad <= 0)
    {
        Console.WriteLine("  Cantidad inválida.");
        continue;
    }

    // 5. Preview de puntos
    int puntosPreview = (int)Math.Round(materialElegido.PuntosPorKg * cantidad);
    Console.ForegroundColor = ConsoleColor.Yellow;
    Console.WriteLine($"\n  ► Recibirá aproximadamente {puntosPreview} puntos por {cantidad:N3} {materialElegido.Unidad} de {materialElegido.Nombre}");
    Console.ResetColor();
    Console.Write("  ¿Confirmar? (s/n): ");
    if (Console.ReadLine()?.Trim().ToLower() != "s") continue;

    // 6. Registrar en la API
    Console.WriteLine("\n  Guardando registro...");
    var respuesta = await api.CrearRegistroAsync(usuario.Id, materialElegido.Id, ESTACION_ID, cantidad);

    if (respuesta is null)
    {
        Console.ForegroundColor = ConsoleColor.Red;
        Console.WriteLine("  Error al guardar el registro. Verifique la conexión con el servidor.");
        Console.ResetColor();
        continue;
    }

    // 7. Confirmación
    Console.ForegroundColor = ConsoleColor.Green;
    Console.WriteLine("\n  ✔ ¡Registro exitoso!");
    Console.ResetColor();
    Console.WriteLine($"  Material   : {materialElegido.Nombre}");
    Console.WriteLine($"  Cantidad   : {cantidad:N3} {materialElegido.Unidad}");
    Console.WriteLine($"  Puntos ganados : +{respuesta.PuntosGanados}");
    Console.ForegroundColor = ConsoleColor.Cyan;
    Console.WriteLine($"  Total acumulado: {respuesta.PuntosTotales:N0} puntos");
    Console.ResetColor();
    Console.WriteLine("\n  ¡Gracias por reciclar y cuidar Sámara!");
}

Console.WriteLine("\n  Sistema cerrado. ¡Hasta pronto!");

static void MostrarBienvenida()
{
    Console.Clear();
    Console.ForegroundColor = ConsoleColor.Green;
    Console.WriteLine(@"
  ██████╗ ███████╗ ██████╗██╗ ██████╗██╗      █████╗      ██╗███████╗
  ██╔══██╗██╔════╝██╔════╝██║██╔════╝██║     ██╔══██╗     ██║██╔════╝
  ██████╔╝█████╗  ██║     ██║██║     ██║     ███████║     ██║█████╗
  ██╔══██╗██╔══╝  ██║     ██║██║     ██║     ██╔══██║██   ██║██╔══╝
  ██║  ██║███████╗╚██████╗██║╚██████╗███████╗██║  ██║╚█████╔╝███████╗
  ╚═╝  ╚═╝╚══════╝ ╚═════╝╚═╝ ╚═════╝╚══════╝╚═╝  ╚═╝ ╚════╝ ╚══════╝
    ");
    Console.ResetColor();
    Console.WriteLine("         Estación de Reciclaje — Sámara, Guanacaste, Costa Rica");
    Console.WriteLine();
}
